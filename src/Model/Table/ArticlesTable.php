<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Utility\Text;

class ArticlesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('title', 'A title is required')
            ->minLength('title', 10, 'The title must be at least 10 characters long')
            ->maxLength('title', 255, 'The title cannot be longer than 255 characters')

            ->notEmptyString('body', 'A body is required')
            ->minLength('body', 10, 'The body must be at least 10 characters long');

        return $validator;
    }

    public function beforeSave($event, $entity, $options)
    {
        if ($entity->isNew() && empty($entity->slug)) {
            $entity->slug = Text::slug($entity->title);
        }
    }
}
