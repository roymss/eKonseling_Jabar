<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Logo
 * 
 * @property int $id_logo
 * @property string $gambar
 *
 * @package App\Models
 */
class Logo extends Model
{
	protected $table = 'logo';
	protected $primaryKey = 'id_logo';
	public $timestamps = false;

	protected $fillable = [
		'gambar'
	];
}
