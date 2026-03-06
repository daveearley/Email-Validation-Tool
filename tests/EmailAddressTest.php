<?php

namespace EmailValidation\Tests;

use EmailValidation\EmailAddress;
use PHPUnit\Framework\TestCase;

class EmailAddressTest extends TestCase
{
    private const VALID_TEST_EMAIL = 'dave@gmail.com';
    private const INVALID_TEST_EMAIL = 'dave----gmail.com';
    private const SUBDOMAIN_TEST_EMAIL = 'dave@mail.example.co.uk';
    private const PUNYCODE_TEST_EMAIL = 'dave@xn--e1afmkfd.xn--p1ai';

    private EmailAddress $validEmail;
    private EmailAddress $invalidEmail;

    public function testAsString(): void
    {
        $this->assertSame(self::VALID_TEST_EMAIL, $this->validEmail->asString());
    }

    public function testGetHostPart(): void
    {
        $this->assertSame('gmail.com', $this->validEmail->getHostPart());
    }

    public function testGetTldPart(): void
    {
        $this->assertSame('com', $this->validEmail->getTopLevelDomainPart());
    }

    public function testGetTldPartForSubdomainHost(): void
    {
        $email = new EmailAddress(self::SUBDOMAIN_TEST_EMAIL);

        $this->assertSame('uk', $email->getTopLevelDomainPart());
    }

    public function testGetHostPartForPunycodeDomain(): void
    {
        $email = new EmailAddress(self::PUNYCODE_TEST_EMAIL);

        $this->assertSame('xn--e1afmkfd.xn--p1ai', $email->getHostPart());
    }

    public function testGetTldPartForPunycodeDomain(): void
    {
        $email = new EmailAddress(self::PUNYCODE_TEST_EMAIL);

        $this->assertSame('xn--p1ai', $email->getTopLevelDomainPart());
    }

    public function testGetNamePart(): void
    {
        $this->assertSame('dave', $this->validEmail->getNamePart());
    }

    public function testGetHostPartForInvalidEmail(): void
    {
        $this->assertNull($this->invalidEmail->getHostPart());
    }

    public function testGetTldPartForInvalidEmail(): void
    {
        $this->assertNull($this->invalidEmail->getTopLevelDomainPart());
    }

    public function testGetNamePartForInvalidEmail(): void
    {
        $this->assertNull($this->invalidEmail->getNamePart());
    }

    public function testIsValidFormat(): void
    {
        $this->assertTrue($this->validEmail->isValidEmailAddressFormat());
    }

    public function testIsValidFormatForInvalidEmail(): void
    {
        $this->assertFalse($this->invalidEmail->isValidEmailAddressFormat());
    }

    protected function setUp(): void
    {
        $this->validEmail = new EmailAddress(self::VALID_TEST_EMAIL);
        $this->invalidEmail = new EmailAddress(self::INVALID_TEST_EMAIL);
    }
}
