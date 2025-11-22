<?php namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
	protected $table = 'tb_doc_categories';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $allowedFields = ['name', 'slug', 'work_group_id'];

	public function getBySlug($slug)
	{
		return $this->where('slug', $slug)->first();
	}
}
