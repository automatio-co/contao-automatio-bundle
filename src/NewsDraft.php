<?php

declare(strict_types=1);

namespace Automatio\ContaoBundle;

use Automatio\AutomatioException;
use Contao\BackendUser;
use Contao\ContentModel;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\CoreBundle\Security\DataContainer\CreateAction;
use Contao\CoreBundle\Slug\Slug;
use Contao\NewsArchiveModel;
use Contao\NewsModel;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Routing\RouterInterface;

/**
 * Saves an article as an unpublished news item with one text element.
 */
class NewsDraft
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly Security $security,
        private readonly Slug $slug,
        private readonly RouterInterface $router,
        private readonly int $archive,
    ) {
    }

    /**
     * @return array{url: string, message: string}
     */
    public function save(string $title, string $html): array
    {
        $this->framework->initialize();
        $archive = $this->findArchive();
        $user = $this->security->getUser();
        $now = time();

        $news = new NewsModel();
        $news->pid = $archive;
        $news->tstamp = $now;
        $news->headline = self::noInsertTags(mb_substr($title, 0, 255));
        $news->alias = $this->slug->generate($title, [], static fn (string $alias): bool => NewsModel::countBy('alias', $alias) > 0);
        $news->author = $user instanceof BackendUser ? (int) $user->id : 0;
        $news->date = $now;
        $news->time = $now;
        $news->source = 'default';
        $news->published = false;
        $news->save();

        $text = new ContentModel();
        $text->pid = $news->id;
        $text->ptable = 'tl_news';
        $text->sorting = 128;
        $text->tstamp = $now;
        $text->type = 'text';
        $text->text = self::noInsertTags($html);
        $text->save();

        return [
            'url' => $this->router->generate('contao_backend', ['do' => 'news', 'table' => 'tl_content', 'id' => $news->id]),
            'message' => 'Saved as unpublished news.',
        ];
    }

    /** An answer is text, so an insert tag in it is shown and not run. */
    private static function noInsertTags(string $text): string
    {
        return str_replace(['{{', '}}'], ['&#123;&#123;', '&#125;&#125;'], $text);
    }

    private function findArchive(): int
    {
        if (!class_exists(NewsModel::class)) {
            throw new AutomatioException('Drafts need the news extension of Contao (contao/news-bundle).', 400);
        }

        $archives = $this->archive > 0 ? [$this->archive] : (NewsArchiveModel::findAll(['order' => 'title'])?->fetchEach('id') ?? []);

        foreach ($archives as $id) {
            if ($this->security->isGranted(ContaoCorePermissions::DC_PREFIX.'tl_news', new CreateAction('tl_news', ['pid' => (int) $id]))) {
                return (int) $id;
            }
        }

        throw new AutomatioException([] === $archives ? 'Make a news archive first. Drafts are saved in it.' : 'You may not write news in this archive.', 403);
    }
}
