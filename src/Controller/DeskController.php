<?php

declare(strict_types=1);

namespace Automatio\ContaoBundle\Controller;

use Automatio\Client;
use Automatio\ContaoBundle\NewsDraft;
use Automatio\Desk;
use Contao\BackendUser;
use Contao\CoreBundle\Csrf\ContaoCsrfTokenManager;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;

/**
 * Answers the research panel. The browser asks again every few seconds, no request waits for a task.
 */
class DeskController
{
    public const MODULE = 'automatio_research';

    public function __construct(
        private readonly Security $security,
        private readonly ContaoCsrfTokenManager $tokens,
        private readonly NewsDraft $drafts,
        private readonly string $key,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $user = $this->security->getUser();

        if (!$user instanceof BackendUser || !$this->security->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, self::MODULE)) {
            return $this->refuse('You may not use the research module.', 403);
        }

        $token = new CsrfToken('contao_csrf_token', (string) $request->request->get('REQUEST_TOKEN'));

        if ($this->tokens->getDefaultTokenValue() !== $token->getValue() && !$this->tokens->isTokenValid($token)) {
            return $this->refuse('Your session has ended. Reload the page.', 400);
        }

        if ('' === $this->key) {
            return $this->refuse('No API key is set. Add AUTOMATIO_API_KEY to the file .env.local of the site.', 200);
        }

        $desk = new Desk(new Client($this->key, null, 'contao'), $this->key, (string) $user->id, $this->drafts->save(...));
        $response = new JsonResponse($desk->handle($request->request->all()));
        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    private function refuse(string $message, int $status): JsonResponse
    {
        return new JsonResponse(['ok' => false, 'again' => false, 'message' => $message], $status);
    }
}
