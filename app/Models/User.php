<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
	use HasFactory, Notifiable, HasRoles;

	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $fillable = [
		'name',
		'email',
		'email_verified_at',
		'password',
		'remember_token',
	];

	public function setPasswordAttribute($value): void
	{
		if (\Illuminate\Support\Str::startsWith((string) $value, ['$2y$', '$2a$'])) {
			$this->attributes['password'] = $value;
			return;
		}
		$this->attributes['password'] = $value ? Hash::make($value) : $this->attributes['password'] ?? null;
	}
}
