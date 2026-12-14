<?php

declare(strict_types=1);

namespace Nowo\ContactFormBundle\Tests\Unit\Form;

use Nowo\ContactFormBundle\Entity\ContactFormTranslation;
use Nowo\ContactFormBundle\Form\ContactFormTranslationType;
use Nowo\ContactFormBundle\Service\ContactFormRichTextSanitizer;
use Nowo\ContactFormBundle\Tests\Support\FormKitTestSupport;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\Validator\Validation;

#[CoversClass(ContactFormTranslationType::class)]
final class ContactFormTranslationTypeTest extends TypeTestCase
{
    /**
     * @return list<ValidatorExtension>
     */
    protected function getExtensions(): array
    {
        return [new ValidatorExtension(Validation::createValidator())];
    }

    /**
     * @return list<object>
     */
    protected function getTypes(): array
    {
        return [
            FormKitTestSupport::withMerger(new ContactFormTranslationType(new ContactFormRichTextSanitizer())),
        ];
    }

    public function testSubmitWithHiddenLocale(): void
    {
        $translation = (new ContactFormTranslation())->setLocale('en');

        $form = $this->factory->create(ContactFormTranslationType::class, $translation, [
            'hide_locale' => true,
        ]);

        $form->submit([
            'locale'            => 'en',
            'title'             => 'Title',
            'description'       => 'Description',
            'successMessage'    => 'Thanks',
            'consentLabel'      => 'I agree',
            'privacyPolicyText' => 'Policy',
        ]);

        self::assertTrue($form->isSynchronized());
        self::assertSame('Title', $translation->getTitle());
        self::assertSame('Thanks', $translation->getSuccessMessage());
    }

    public function testSubmitSanitizesConsentLabelHtml(): void
    {
        $translation = (new ContactFormTranslation())->setLocale('en');

        $form = $this->factory->create(ContactFormTranslationType::class, $translation, [
            'hide_locale' => true,
        ]);

        $form->submit([
            'locale'       => 'en',
            'title'        => 'Title',
            'consentLabel' => 'I agree <script>alert(1)</script><a href="https://example.com/privacy">privacy</a>',
        ]);

        self::assertTrue($form->isSynchronized());
        $label = (string) $translation->getConsentLabel();
        self::assertStringNotContainsString('<script>', $label);
        self::assertStringContainsString('https://example.com/privacy', $label);
    }

    public function testSubmitWithVisibleLocaleField(): void
    {
        $translation = new ContactFormTranslation();

        $form = $this->factory->create(ContactFormTranslationType::class, $translation, [
            'hide_locale' => false,
        ]);

        $form->submit([
            'locale' => 'fr',
            'title'  => 'Bonjour',
        ]);

        self::assertTrue($form->isSynchronized());
        self::assertSame('fr', $translation->getLocale());
    }

    /**
     * 2.1: per-locale legal URLs, http(s) only (no javascript: / data:), like the form-level URL.
     */
    public function testLegalUrlsAreStoredAndOnlyHttpIsAccepted(): void
    {
        $translation = (new ContactFormTranslation())->setLocale('es');
        $form        = $this->factory->create(ContactFormTranslationType::class, $translation, ['hide_locale' => true]);

        $form->submit([
            'locale'           => 'es',
            'title'            => 'Contacto',
            'privacyPolicyUrl' => 'https://example.com/es/privacidad',
            'termsUrl'         => 'https://example.com/es/terminos',
        ]);

        self::assertTrue($form->isValid());
        self::assertSame('https://example.com/es/privacidad', $translation->getPrivacyPolicyUrl());
        self::assertSame('https://example.com/es/terminos', $translation->getTermsUrl());

        foreach (['javascript:alert(1)', 'data:text/html,<script>alert(1)</script>', 'ftp://example.com/terms'] as $unsafe) {
            $form = $this->factory->create(ContactFormTranslationType::class, (new ContactFormTranslation())->setLocale('es'), ['hide_locale' => true]);
            $form->submit(['locale' => 'es', 'title' => 'Contacto', 'privacyPolicyUrl' => $unsafe, 'termsUrl' => $unsafe]);

            self::assertFalse($form->isValid(), $unsafe);
            self::assertCount(1, $form->get('privacyPolicyUrl')->getErrors(), $unsafe);
            self::assertCount(1, $form->get('termsUrl')->getErrors(), $unsafe);
        }
    }
}
