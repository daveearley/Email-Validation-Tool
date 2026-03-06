<?php

declare(strict_types=1);

namespace EmailValidation;

class EmailAddress
{
    public const EMAIL_NAME_PART = 0;
    public const EMAIL_HOST_PART = 1;

    private string $emailAddress;

    public function __construct(string $emailAddress)
    {
        $this->emailAddress = $emailAddress;
    }

    public function getNamePart(): ?string
    {
        if ($this->isValidEmailAddressFormat()) {
            return $this->getEmailPart(self::EMAIL_NAME_PART);
        }

        return null;
    }

    public function isValidEmailAddressFormat(): bool
    {
        return filter_var($this->getNormalizedEmailAddress(), FILTER_VALIDATE_EMAIL) !== false;
    }

    public function getHostPart(bool $returnFqdn = false): ?string
    {
        if (!$this->isValidEmailAddressFormat()) {
            return null;
        }

        $hostPart = $this->normalizeHostPart($this->getEmailPart(self::EMAIL_HOST_PART));

        return $hostPart . ($returnFqdn ? '.' : '');
    }

    public function getTopLevelDomainPart(): ?string
    {
        if (!$this->isValidEmailAddressFormat()) {
            return null;
        }

        $hostPart = $this->normalizeHostPart($this->getEmailPart(self::EMAIL_HOST_PART));
        $hostParts = explode('.', trim($hostPart, '.'));
        $topLevelDomain = end($hostParts);

        return $topLevelDomain !== false ? $topLevelDomain : null;
    }

    public function asString(): string
    {
        return $this->emailAddress;
    }

    private function getNormalizedEmailAddress(): string
    {
        $emailParts = explode('@', $this->emailAddress, 2);

        if (count($emailParts) !== 2) {
            return $this->emailAddress;
        }

        [$localPart, $hostPart] = $emailParts;

        return $localPart . '@' . $this->normalizeHostPart($hostPart);
    }

    private function getEmailPart(int $partNumber): string
    {
        return (explode('@', $this->emailAddress, 2))[$partNumber];
    }

    private function normalizeHostPart(string $hostPart): string
    {
        $hostPart = trim($hostPart);

        if (!function_exists('idn_to_ascii')) {
            return $hostPart;
        }

        $normalizedHostPart = idn_to_ascii($hostPart, IDNA_DEFAULT);

        return $normalizedHostPart !== false ? $normalizedHostPart : $hostPart;
    }
}
