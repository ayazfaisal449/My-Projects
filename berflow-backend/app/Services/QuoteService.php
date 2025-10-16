<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\DomCrawler\Crawler;

class QuoteService
{
    protected $quoteSources = [
        'patient'  => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/health-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
        'hospital' => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/healing-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
        'doctor'   => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/medicine-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
        'owner'    => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/leadership-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
        'pharmacy' => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/pharmacy-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
        'admin'    => [
            'url'             => 'https://www.goodhousekeeping.com/health/wellness/g2401/inspirational-quotes/',
            'backup_url'      => 'https://www.brainyquote.com/topics/management-quotes',
            'selector'        => 'div.listicle-container h2, div.listicle-container p',
            'backup_selector' => '.b-qt .qll-text',
            'is_proverb'      => false,
        ],
    ];

    public function getQuote(string $portalType): string
    {
        if (! array_key_exists($portalType, $this->quoteSources)) {
            $portalType = 'patient';
        }

        return Cache::remember("quote_{$portalType}_" . now()->format('Ymd'), now()->addDay(), function () use ($portalType) {
            $source = $this->quoteSources[$portalType];

            // Try primary URL first
            $quotes = $this->fetchQuotesFromUrl($source['url'], $source['selector'], $source['is_proverb']);

            // If primary fails, try backup URL
            if (empty($quotes) && isset($source['backup_url'])) {
                $quotes = $this->fetchQuotesFromUrl($source['backup_url'], $source['backup_selector'], $source['is_proverb']);
            }

            if (! empty($quotes)) {
                return $this->formatQuote($quotes[array_rand($quotes)], $portalType);
            }

            return $this->getDefaultQuote($portalType);
        });
    }

    protected function fetchQuotesFromUrl(string $url, string $selector, bool $isProverb): array
    {
        try {
            $response = Http::timeout(10)->retry(2, 100)->get($url);

            if ($response->successful()) {
                return $this->parseQuotes($response->body(), $selector, $isProverb);
            }
        } catch (\Exception $e) {
            report($e);
            \Log::error("Failed to fetch quotes from {$url}: " . $e->getMessage());
        }

        return [];
    }

    protected function parseQuotes(string $html, string $selector, bool $isProverb): array
    {
        $crawler = new Crawler($html);
        $quotes  = [];

        $crawler->filter($selector)->each(function (Crawler $node) use (&$quotes, $isProverb) {
            // Get the entire node HTML to preserve formatting
            $html = $node->html();

            // Clean up the HTML to preserve author information
            $text = $this->cleanHtmlToText($html);

            if ($this->isValidQuote($text, $isProverb)) {
                $quotes[] = $text;
            }
        });

        return $quotes;
    }

    protected function cleanHtmlToText(string $html): string
    {
        // Convert <br> tags to newlines
        $html = str_replace(['<br>', '<br/>', '<br />'], "\n", $html);

        // Convert <em> tags to italics (or keep as is for author attribution)
        $html = preg_replace('/<em>(.*?)<\/em>/', '—$1', $html);

        // Remove all other HTML tags
        $text = strip_tags($html);

        // Normalize whitespace
        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    protected function isValidQuote(string $text, bool $isProverb): bool
    {
        $minLength = $isProverb ? 20 : 10; // Reduced minimum length to accommodate shorter quotes
        $maxLength = 300;

        return Str::length($text) >= $minLength &&
        Str::length($text) <= $maxLength &&
        ! Str::contains($text, ['<', '>', 'http', '©', 'Privacy Policy']);
    }

    protected function formatQuote(string $quote, string $portalType): string
    {
        // Clean up the quote
        $quote = preg_replace('/\s+/', ' ', $quote);
        $quote = trim($quote, " \t\n\r\0\x0B\"'-");

        // Add attribution if missing for non-proverbs
        if (! $this->quoteSources[$portalType]['is_proverb'] &&
            ! preg_match('/\s[-—–]\s[A-Z]/', $quote)) {
            $quote .= "";
        }

        return $quote;
    }

    protected function getDefaultQuote(string $portalType): string
    {
        $defaultQuotes = [
            'patient'  => [
                'Health is a state of complete physical, mental and social well-being and not merely the absence of disease or infirmity. — World Health Organization',
                'Health is the greatest gift, contentment the greatest wealth, faithfulness the best relationship. — Buddha',
                'He who has health has hope; and he who has hope, has everything. — Thomas Carlyle',
                'Take care of your body. It\'s the only place you have to live. — Jim Rohn',
                'I have chosen to be happy because it is good for my health. — Voltaire',
                'Wellness is not a medical fix but a way of living. — Greg Anderson',
                'Your mental health matters more than any external validation. — Unknown',
                'Healing is not linear, but it is possible. — Unknown',
            ],
            'hospital' => [
                'Wherever the art of medicine is loved, there is also a love of humanity. — Hippocrates',
                'Healing is a matter of time, but it is sometimes also a matter of opportunity. — Hippocrates',
                'The best doctor gives the least medicines. — Benjamin Franklin',
                'No matter how much it gets abused, the body can restore balance. — Deepak Chopra',
                'Healthy citizens are the greatest asset any country can have. — Winston Churchill',
                'Medicine is not only a science; it is also an art. — Paracelsus',
                'The art of healing comes from nature, not from the physician. — Paracelsus',
                'Cure sometimes, treat often, comfort always. — Hippocrates',
            ],
            'doctor'   => [
                'The good physician treats the disease; the great physician treats the patient who has the disease. — William Osler',
                'Cure sometimes, treat often, comfort always. — Hippocrates',
                'Medicine is not only a science; it is also an art. — Paracelsus',
                'The physician must be able to tell the antecedents, know the present, and foretell the future. — Hippocrates',
                'Wherever the art of medicine is loved, there is also a love of humanity. — Hippocrates',
                'The art of medicine consists in amusing the patient while nature cures the disease. — Voltaire',
                'A good physician treats the disease; a great physician treats the patient. — William Osler',
                'Medicine is a science of uncertainty and an art of probability. — William Osler',
            ],
            'owner'    => [
                'If you want to go quickly, go alone. If you want to go far, go together. — African Proverb',
                'Leadership is not about being in charge. It is about taking care of those in your charge. — Simon Sinek',
                'A leader is one who knows the way, goes the way, and shows the way. — John C. Maxwell',
                'The greatest leader is not necessarily the one who does the greatest things. He is the one that gets the people to do the greatest things. — Ronald Reagan',
                'People are just as happy as they make up their minds to be. — Abraham Lincoln',
                'Success is not final, failure is not fatal: it is the courage to continue that counts. — Winston Churchill',
                'The way to get started is to quit talking and begin doing. — Walt Disney',
                'Innovation distinguishes between a leader and a follower. — Steve Jobs',
            ],
            'pharmacy' => [
                'Let food be thy medicine and medicine be thy food. — Hippocrates',
                'The pharmacist is the last line of defense for the patient. — Unknown',
                'Medicine is not only a science; it is also an art. — Paracelsus',
                'The art of healing comes from nature, not from the physician. — Paracelsus',
                'He who has health has hope; and he who has hope, has everything. — Thomas Carlyle',
                'Health is the greatest gift, contentment the greatest wealth. — Buddha',
                'Prevention is better than cure. — Desiderius Erasmus',
                'The groundwork for all happiness is good health. — Leigh Hunt',
            ],
            'admin'    => [
                'The best way to find out if you can trust somebody is to trust them. — Ernest Hemingway',
                'Management is doing things right; leadership is doing the right things. — Peter Drucker',
                'Efficiency is doing things right. Effectiveness is doing the right things. — Peter Drucker',
                'The secret of getting ahead is getting started. — Mark Twain',
                'Quality is not an act, it is a habit. — Aristotle',
                'Systems run the business and people run the systems. — Michael Gerber',
                'The devil is in the details, but so is salvation. — Hyman G. Rickover',
                'In the middle of difficulty lies opportunity. — Albert Einstein',
            ],
        ];

        $quotes = $defaultQuotes[$portalType] ?? $defaultQuotes['patient'];
        return $quotes[array_rand($quotes)];
    }
}
