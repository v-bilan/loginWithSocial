<?php

namespace App\Controller;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

final class FacebookController extends AbstractController
{
    #[Route("/connect/facebook", name: "connect_facebook_start")]
    public function connectAction(ClientRegistry $clientRegistry)
    {

        return $clientRegistry
            ->getClient('facebook') // key used in config/packages/knpu_oauth2_client.yaml
            ->redirect([
                'public_profile',
                'email'
            ], []);
    }

    #[Route("/connect/facebook/check", name: "connect_facebook_check")]
    public function connectCheckAction(ClientRegistry $clientRegistry)
    {
        return $this->redirectToRoute('app_home');
    }
}
