<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * GBF tag cleaner ported from PySword pysword/cleaner.py GBFCleaner.
 */
class GBFCleaner extends Cleaner
{
    /** @var list<string> */
    private array $removeContentRegexes = [
        '/<TB>.*?<Tb>/', '/<TC>.*?<Tc>/', '/<TH>.*?<Th>/', '/<TS>.*?<Ts>/', '/<TT>.*?<Tt>/',
        '/<TN>.*?<Tn>/', '/<TA>.*?<Ta>/', '/<TP>.*?<Tp>/',
        '/<FB>.*?<fb>/', '/<FC>.*?<fc>/', '/<FI>.*?<fi>/', '/<FN.*?>.*?<fn>/', '/<FO>.*?<fo>/',
        '/<FR>.*?<fr>/', '/<FS>.*?<fs>/', '/<FU>.*?<fu>/', '/<FV>.*?<fv>/',
        '/<RF>.*?<Rf>/', '/<RB>/', '/<RP.*?>/', '/<Rp.*?>/', '/<RX.*?>/', '/<Rx.*?>/',
        '/<H.*?>/', '/<B.*?>/', '/<ZZ>/', '/<D.*?>/', '/<J.*?>/', '/<P.>/',
        '/<W.*?>/', '/<S.*?>/', '/<N.*?>/', '/<C.>/',
    ];

    public function clean(string $text): string
    {
        foreach ($this->removeContentRegexes as $regex) {
            $text = (string) preg_replace($regex, '', $text);
        }

        return $text;
    }
}
