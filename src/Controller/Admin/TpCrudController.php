<?php

namespace App\Controller\Admin;

use App\Entity\Tp;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class TpCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Tp::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
