<?php

declare(strict_types=1);

namespace Simpay\Model\Request;

class Antifraud implements RequestInterface
{
    private ?string $useragent;
    private ?string $steamid;
    private ?string $mcusername;
    private ?string $mcid;

    /**
     * @param int|string|null $steamid STEAMID64. The API requires it as a string of digits,
     *                                 so integers are converted.
     */
    public function __construct(
        ?string $useragent = null,
        $steamid = null,
        ?string $mcusername = null,
        ?string $mcid = null
    ) {
        $this->useragent = $useragent;
        $this->steamid = null === $steamid ? null : (string) $steamid;
        $this->mcusername = $mcusername;
        $this->mcid = $mcid;
    }

    public function toArray(): array
    {
        return [
            'antifraud' => [
                'useragent' => $this->useragent,
                'steamid' => $this->steamid,
                'mcusername' => $this->mcusername,
                'mcid' => $this->mcid,
            ],
        ];
    }
}
