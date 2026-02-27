<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

class MyController extends AbstractController
{
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/admin/img', name: 'admin_img')]
    public function adminImg(): BinaryFileResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN', null, 'Unable to access this page!');
        // Această variantă funcționează oriunde (Docker sau local)
        $caleImagine = $this->getParameter('kernel.project_dir') . '/public/img/admin_img.jpg';

        return $this->file($caleImagine, null, ResponseHeaderBag::DISPOSITION_INLINE);
        //return $this->file('\app\public\img\admin_img.jpg', "", ResponseHeaderBag::DISPOSITION_INLINE);
    }
}
