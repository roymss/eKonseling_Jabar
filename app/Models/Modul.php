<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Modul
 * 
 * @property int $id_modul
 * @property string $nama_modul
 * @property string $username
 * @property string $link
 * @property string $static_content
 * @property string $gambar
 * @property string $publish
 * @property string $status
 * @property string $aktif
 * @property int $urutan
 * @property string $link_seo
 *
 * @package App\Models
 */
class Modul extends Model
{
	protected $table = 'modul';
	protected $primaryKey = 'id_modul';
	public $timestamps = false;

	protected $casts = [
		'urutan' => 'int'
	];

	protected $fillable = [
		'nama_modul',
		'username',
		'link',
		'static_content',
		'gambar',
		'publish',
		'status',
		'aktif',
		'urutan',
		'link_seo'
	];
}
