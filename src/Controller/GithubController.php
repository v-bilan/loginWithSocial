<?php

namespace App\Controller;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

final class GithubController extends AbstractController
{

    #[Route("/connect/github", name: "connect_github_start")]
    public function connectAction(ClientRegistry $clientRegistry)
    {

        return $clientRegistry
            ->getClient('github') // key used in config/packages/knpu_oauth2_client.yaml
            ->redirect([
                'user',
                'email'
            ], []);
    }

    #[Route("/connect/github/check", name: "connect_github_check")]
    public function connectCheckAction(ClientRegistry $clientRegistry)
    {
        return $this->redirectToRoute('app_home');
    }
}
