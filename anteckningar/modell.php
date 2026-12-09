<?php

class Anteckning {
    private $text;
    private $forfattare;
    private $datum;

    public function __construct($text, $forfattare, $datum = null) {
        $this->text = $text;
        $this->forfattare = $forfattare;
        $this->datum = $datum ?? date('Y-m-d H:i');
    }

    public function getText()       { return $this->text; }
    public function getForfattare() { return $this->forfattare; }
    public function getDatum()      { return $this->datum; }

    public function toArray() {
        return [
            'text' => $this->text,
            'forfattare' => $this->forfattare,
            'datum' => $this->datum
        ];
    }

    public static function fromArray($data) {
        return new Anteckning($data['text'], $data['forfattare'], $data['datum']);
    }
}


class Anteckningsbok {
    private $fil;

    public function __construct($fil) {
        $this->fil = $fil;

        $mapp = dirname($fil);
        if (!is_dir($mapp)) {
            mkdir($mapp);
        }
    }

    public function spara(Anteckning $anteckning) {
        $rad = json_encode($anteckning->toArray(), JSON_UNESCAPED_UNICODE);

        $handtag = fopen($this->fil, 'a');   
        fwrite($handtag, $rad . PHP_EOL);
        fclose($handtag);
    }

    public function hamtaAlla() {
        if (!file_exists($this->fil)) {
            return [];
        }

        $rader = file($this->fil, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $anteckningar = [];

        foreach ($rader as $rad) {
            $data = json_decode($rad, true);
            if ($data) {
                $anteckningar[] = Anteckning::fromArray($data);
            }
        }

        return array_reverse($anteckningar);
    }
}