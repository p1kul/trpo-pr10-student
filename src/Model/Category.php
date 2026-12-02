<?php
namespace App\Model;

final class Category
{
    public function __construct(public string $id, public string $name)
    {
    }
}
