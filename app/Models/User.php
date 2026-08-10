<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 * 
 * @property string $username
 * @property string $password
 * @property string $nama_lengkap
 * @property string $email
 * @property string $no_telp
 * @property string|null $jenis_kelamin
 * @property string|null $alamat_lengkap
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $status_kawin
 * @property string $agama
 * @property string $perangkat_daerah
 * @property string $foto
 * @property string $level
 * @property string $blokir
 * @property string $id_session
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	protected $table = 'users';
	protected $primaryKey = 'username';
	public $incrementing = false;
	public $timestamps = false;

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'password',
		'nama_lengkap',
		'email',
		'no_telp',
		'jenis_kelamin',
		'alamat_lengkap',
		'tempat_lahir',
		'tanggal_lahir',
		'status_kawin',
		'agama',
		'perangkat_daerah',
		'foto',
		'level',
		'blokir',
		'id_session'
	];
}
