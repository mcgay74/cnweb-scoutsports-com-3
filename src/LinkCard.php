<?php

class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $image;

    public function __construct(string $url, string $title, string $description = '', string $image = '')
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
    }

    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedImage = htmlspecialchars($this->image, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $html = '<div class="link-card">';
        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">';
        if ($escapedImage !== '') {
            $html .= '<img src="' . $escapedImage . '" alt="' . $escapedTitle . '" class="link-card-image" />';
        }
        $html .= '<div class="link-card-content">';
        $html .= '<h3 class="link-card-title">' . $escapedTitle . '</h3>';
        if ($escapedDescription !== '') {
            $html .= '<p class="link-card-description">' . $escapedDescription . '</p>';
        }
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';

        return $html;
    }
}

function renderLinkCard(string $url, string $title, string $description = '', string $image = ''): string
{
    $card = new LinkCard($url, $title, $description, $image);
    return $card->render();
}

$sampleData = [
    'url' => 'https://cnweb-scoutsports.com',
    'title' => '球探体育',
    'description' => '专业的体育数据与资讯平台，提供实时比分、赛事分析和深度报道。',
    'image' => '',
];

echo renderLinkCard(
    $sampleData['url'],
    $sampleData['title'],
    $sampleData['description'],
    $sampleData['image']
);