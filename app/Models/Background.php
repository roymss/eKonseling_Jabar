<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Background
 * 
 * @property int $id_background
 * @property string $gambar
 *
 * @package App\Models
 */
class Background extends Model
{
	protected $table = 'background';
	protected $primaryKey = 'id_background';
	public $timestamps = false;

	protected $fillable = [
		'gambar'
	];
}
