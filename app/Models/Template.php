<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Template
 * 
 * @property int $id_templates
 * @property string $judul
 * @property string $username
 * @property string $pembuat
 * @property string $folder
 * @property string $aktif
 *
 * @package App\Models
 */
class Template extends Model
{
	protected $table = 'templates';
	protected $primaryKey = 'id_templates';
	public $timestamps = false;

	protected $fillable = [
		'judul',
		'username',
		'pembuat',
		'folder',
		'aktif'
	];
}
