<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Kategori
 * 
 * @property int $id_kategori
 * @property string $nama_kategori
 * @property string $username
 * @property string $kategori_seo
 * @property string $aktif
 * @property int $sidebar
 *
 * @package App\Models
 */
class Kategori extends Model
{
	protected $table = 'kategori';
	protected $primaryKey = 'id_kategori';
	public $timestamps = false;

	protected $casts = [
		'sidebar' => 'int'
	];

	protected $fillable = [
		'nama_kategori',
		'username',
		'kategori_seo',
		'aktif',
		'sidebar'
	];
}
