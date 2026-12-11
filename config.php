<?php
declare(strict_types=1);

final class Cfg_Call
{
    public const BUILD = '28zw-d1586d';
    private const SCORES = ["core" => 4, "utils" => 3, "misc" => 7];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 7e2g-f1be
