<?php

abstract class Category
{
    abstract public function getMyCategory(): void;
}

class Attualita extends Category
{
    public function getMyCategory(): void
    {
        echo "Attualità" . PHP_EOL;
    }
}

class Sport extends Category
{
    public function getMyCategory(): void
    {
        echo "Sport" . PHP_EOL;
    }
}

class Gossip extends Category
{
    public function getMyCategory(): void
    {
        echo "Gossip" . PHP_EOL;
    }
}

class Storia extends Category
{
    public function getMyCategory(): void
    {
        echo "Storia" . PHP_EOL;
    }
}

// Esempio di utilizzo delle quattro categorie.
$categories = [new Attualita(), new Sport(), new Gossip(), new Storia()];

foreach ($categories as $category) {
    $category->getMyCategory();
}
