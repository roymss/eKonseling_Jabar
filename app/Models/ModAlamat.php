<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ModAlamat
 * 
 * @property int $id_alamat
 * @property string $alamat
 *
 * @package App\Models
 */
class ModAlamat extends Model
{
	protected $table = 'mod_alamat';
	protected $primaryKey = 'id_alamat';
	public $timestamps = false;

	protected $fillable = [
		'alamat'
	];
}
