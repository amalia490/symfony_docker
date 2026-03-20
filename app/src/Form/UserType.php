<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['data'] ?? null;
        $isNewUser = !($user && $user->getId());
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
                'attr' => ['placeholder' => 'Enter email...', 'class' => 'form-control', 'autocomplete' => 'off']
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'User Roles',
                'choices'  => [
                    'User' => 'ROLE_USER',
                    'Admin' => 'ROLE_ADMIN',
                ],
                'multiple' => true,
                'expanded' => true,
                'label_attr' => ['class' => 'font-weight-bold'],
            ])
        ;
        if ($isNewUser){
            $builder
                ->add('password', PasswordType::class, [
                    'label' => 'Password',
                    'attr' => ['placeholder' => 'Set a password...', 'class' => 'form-control', 'autocomplete' => 'new-password']
                ])
            ;
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
