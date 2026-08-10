<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsersModul
 * 
 * @property int $id_umod
 * @property string $id_session
 * @property int $id_modul
 *
 * @package App\Models
 */
class UsersModul extends Model
{
	protected $table = 'users_modul';
	protected $primaryKey = 'id_umod';
	public $timestamps = false;

	protected $casts = [
		'id_modul' => 'int'
	];

	protected $fillable = [
		'id_session',
		'id_modul'
	];
}
