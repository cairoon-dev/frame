<?php 

class User {
    use Model;

    protected $table = "users";

    protected $allowed_columns = [
        'email',
        'password'
    ];

}