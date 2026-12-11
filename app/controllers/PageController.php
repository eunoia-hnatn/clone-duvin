<?php
/**
 * PageController
 * Xử lý các trang tĩnh/nội dung của DuVin
 */
class PageController extends BaseController
{
    protected ?string $layout = 'layouts/master';

    public function __construct(private SiteRepository $site, private ArticleRepository $articles)
    {
    }

    /**
     * Về DuVin — GET /ve-duvin
     */
    public function about(): void
    {
        $pageTitle = 'Về DuVin | DuVin';
        $this->render('about', [
            'pageTitle'  => $pageTitle,
            'pageStyles' => ['/assets/css/about.css'],
            'site'       => $this->site->content(),
        ]);
    }

    /**
     * Về nhà sáng lập — GET /ve-nha-sang-lap
     */
    public function founder(): void
    {
        $pageTitle = 'Về Nhà Sáng Lập | DuVin';
        $this->render('founder', [
            'pageTitle'  => $pageTitle,
            'pageStyles' => ['/assets/css/founder.css'],
            'site'       => $this->site->content(),
        ]);
    }

    public function personalizedService(): void
    {
        $content = $this->site->personalizedService();
        if ($content === []) {
            $this->notFound();
            return;
        }
        $this->render('personalized-service', [
            'pageTitle' => ($content['title'] ?? 'Dịch vụ cá nhân hoá') . ' | Duvin',
            'pageStyles' => ['/assets/css/personalized-service.css'],
            'service' => $content,
            'site' => $this->site->content(),
        ]);
    }

    /**
     * Kiến thức rượu vang — GET /kien-thuc-ruou-vang
     */
    public function blog(int $page = 1): void
    {
        $pagination = $this->articles->paginate($page);
        if ($page > $pagination['pages']) {
            $this->notFound();
            return;
        }
        $this->render('blog', [
            'pageTitle'         => 'Wine Knowledge | Duvin',
            'pageStyles'        => ['/assets/css/blog.css'],
            'site'              => $this->site->content(),
            'articles'          => $pagination['items'],
            'articleCategories' => $this->articles->categories(),
            'pagination'        => $pagination,
        ]);
    }

    public function article(string $slug): void
    {
        $article = $this->articles->findBySlug($slug);
        if ($article === null) {
            $this->notFound();
            return;
        }
        $this->render('article', [
            'pageTitle'  => $article['title'] . ' | Duvin',
            'pageStyles' => ['/assets/css/blog.css'],
            'article'    => $article,
            'site'       => $this->site->content(),
        ]);
    }

    public function lostPassword(): void
    {
        $this->render('lost-password', [
            'pageTitle' => 'Khôi phục mật khẩu | Duvin',
            'site' => $this->site->content(),
        ]);
    }
}
