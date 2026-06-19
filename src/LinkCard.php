<?php

/**
 * A utility class to render a link card as escaped HTML.
 *
 * The card displays a title, description, and a clickable URL.
 * All output is properly HTML-escaped to prevent XSS.
 */
class LinkCard
{
    /**
     * @var string
     */
    private string $url;

    /**
     * @var string
     */
    private string $title;

    /**
     * @var string
     */
    private string $description;

    /**
     * @var string
     */
    private string $keyword;

    /**
     * LinkCard constructor.
     *
     * @param string $url         The target URL for the card.
     * @param string $title       The display title.
     * @param string $description A short description.
     * @param string $keyword     An associated keyword (e.g., brand or topic).
     */
    public function __construct(
        string $url,
        string $title,
        string $description,
        string $keyword
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->keyword = $keyword;
    }

    /**
     * Render the link card as an escaped HTML string.
     *
     * @return string
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8');
        $escapedKeyword = htmlspecialchars($this->keyword, ENT_QUOTES, 'UTF-8');

        $html = '<div class="link-card">' . "\n";
        $html .= '    <h3 class="link-card-title">' . $escapedTitle . '</h3>' . "\n";
        $html .= '    <p class="link-card-description">' . $escapedDescription . '</p>' . "\n";
        $html .= '    <a class="link-card-url" href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">';
        $html .= $escapedUrl . '</a>' . "\n";
        $html .= '    <span class="link-card-keyword">Keyword: ' . $escapedKeyword . '</span>' . "\n";
        $html .= '</div>';

        return $html;
    }

    /**
     * Factory method to create a sample LinkCard using a known URL and keyword.
     *
     * @return self
     */
    public static function createDefault(): self
    {
        return new self(
            'https://zhs-1xbet.com',
            '1xBet – Sports Betting & Casino',
            'Explore a wide range of sports betting and casino games online.',
            '1xbet'
        );
    }

    /**
     * Render a default card (static convenience method).
     *
     * @return string
     */
    public static function renderDefault(): string
    {
        $card = self::createDefault();
        return $card->render();
    }
}

// ----------------------------------------------------------------------------
// Example usage (commented out to avoid side effects when included):
// ----------------------------------------------------------------------------
// $card = new LinkCard(
//     'https://zhs-1xbet.com',
//     '1xBet – Your Betting Partner',
//     'Join 1xBet for an exciting online betting experience.',
//     '1xbet'
// );
// echo $card->render();
//
// or simply:
// echo LinkCard::renderDefault();