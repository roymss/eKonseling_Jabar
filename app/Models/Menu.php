<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Menu
 * 
 * @property int $id_menu
 * @property int $id_parent
 * @property string $nama_menu
 * @property string $link
 * @property string $aktif
 * @property string|null $position
 * @property int $urutan
 *
 * @package App\Models
 */
class Menu extends Model
{
	protected $table = 'menu';
	protected $primaryKey = 'id_menu';
	public $timestamps = false;

	protected $casts = [
		'id_parent' => 'int',
		'urutan' => 'int'
	];

	protected $fillable = [
		'id_parent',
		'nama_menu',
		'link',
		'aktif',
		'position',
		'urutan'
	];
}
