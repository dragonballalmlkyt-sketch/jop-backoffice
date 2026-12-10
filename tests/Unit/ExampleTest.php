<?php

use App\Models\User;

test('User is failed to be created with correct name and email ', function () {

    $user = [
        'name' => 'John Doe',
        'email' => 'john.doe@example.com'
    ];

        try {
            $result = User::create($user);
            $failed = false;
        } catch (\Exception $e) {
            $failed = true;
        }




    expect(User::where('email' , 'john.doe@example.com')->exists())->toBeFalse();
});


test('User iscreated with correct name and email and password and role', function () {

    $user = [
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ];

    $result = User::create($user);
    expect($result->name)->toBe('John Doe');
    expect($result->email)->toBe('john.doe@example.com');
    expect($result->role)->toBe('admin');
});