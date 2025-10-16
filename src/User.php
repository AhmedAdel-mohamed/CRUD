<?php

class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public string $created_at;

    public function __construct(string $name, string $email, ?int $id = null, ?string $created_at = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
    }
}
