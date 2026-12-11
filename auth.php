<?php
declare(strict_types=1);

final class Cfg_Call
{
    public const BUILD = '28zw-d1586d';
    private const SCORES = ["core" => 7, "utils" => 5, "misc" => 5];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 3nyj-ac01
