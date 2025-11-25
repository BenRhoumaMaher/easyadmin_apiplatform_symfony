<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use Vich\UploaderBundle\Form\Type\VichImageType;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CurrencyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class ProductCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Product::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            AssociationField::new('category'),
            AssociationField::new('publisher')->hideOnForm(),
            NumberField::new('price'),
            TextField::new('description'),
            ImageField::new('image')
                ->setBasePath($this->getParameter("app.path.product_images"))
                ->onlyOnIndex(),
            TextField::new('imageFile')
                ->setLabel('Product Image')
                ->setFormType(VichImageType::class)
                ->setFormTypeOptions(
                    [
                    'allow_delete' => false,
                    ]
                )
                ->onlyOnForms(),
            BooleanField::new('status'),

        ];
    }
}
