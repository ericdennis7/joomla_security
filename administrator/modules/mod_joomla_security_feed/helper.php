<?php
defined('_JEXEC') or die;

use Joomla\Http\HttpFactory;

class ModJoomlaSecurityFeedHelper
{
    public static function getFeedItems($url, $limit = 3)
    {
        try {
            $factory  = new HttpFactory();
            $client   = $factory->getHttp();
            $response = $client->get($url, [], ['timeout' => 5]);
            if ($response->code !== 200) {
                return [];
            }
            $body = $response->body;
        } catch (Exception $e) {
            return [];
        }

        try {
            $xml = new SimpleXMLElement($body);
        } catch (Exception $e) {
            return [];
        }

        $items = [];
        $count = 0;

        foreach ($xml->channel->item as $xmlItem) {
            if ($count >= $limit) {
                break;
            }

            $rawTitle = (string) $xmlItem->title;
            $desc     = (string) $xmlItem->description;

            // Extract advisory code from title: "[20260520] - Framework - Title" → code + clean title
            $code  = '';
            $title = $rawTitle;
            if (preg_match('/^\[([^\]]+)\]\s*-\s*(.+)$/', trim($rawTitle), $m)) {
                $code  = $m[1];
                $title = trim($m[2]);
            }

            $parsed = self::parseDescription($desc);

            $items[] = [
                'title'       => $title,
                'code'        => $code,
                'link'        => (string) $xmlItem->link,
                'pubDate'     => (string) $xmlItem->pubDate,
                'cve'         => $parsed['cve'],
                'severity'    => $parsed['severity'],
                'impact'      => $parsed['impact'],
                'exploitType' => $parsed['exploitType'],
                'description' => $parsed['description'],
                'affected'    => $parsed['affected'],
                'solution'    => $parsed['solution'],
            ];

            $count++;
        }

        return $items;
    }

    /**
     * Parse the structured CDATA description from Joomla's security RSS.
     *
     * Structure:
     *   <ul> with <li><strong>Label:</strong> Value</li> rows
     *   <h3>Description</h3><div>...</div>
     *   <h3>Affected Installs</h3><p>...</p>
     *   <h3>Solution</h3><p>...</p>
     */
    private static function parseDescription(string $html): array
    {
        $result = [
            'cve'         => '',
            'severity'    => '',
            'impact'      => '',
            'exploitType' => '',
            'description' => '',
            'affected'    => '',
            'solution'    => '',
        ];

        if (empty(trim($html))) {
            return $result;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($dom);

        // --- Metadata from <ul><li><strong>Label:</strong> value</li></ul> ---
        $listItems = $xpath->query('//ul/li');
        foreach ($listItems as $li) {
            $strong = $xpath->query('strong', $li)->item(0);
            if (!$strong) {
                continue;
            }
            $label = strtolower(trim(str_replace(':', '', $strong->textContent)));
            // Full li text minus the label text gives the value
            $value = trim(str_replace($strong->textContent, '', $li->textContent));

            switch ($label) {
                case 'severity':
                    $result['severity'] = $value;
                    break;
                case 'impact':
                    $result['impact'] = $value;
                    break;
                case 'exploit type':
                    $result['exploitType'] = $value;
                    break;
                case 'cve number':
                    // Grab the anchor text (the CVE ID) not just the text node
                    $a = $xpath->query('a', $li)->item(0);
                    $result['cve'] = $a ? trim($a->textContent) : $value;
                    break;
            }
        }

        // --- Sections after <h3> headings ---
        $h3s = $xpath->query('//h3');
        foreach ($h3s as $h3) {
            $heading = strtolower(trim($h3->textContent));
            $next    = $h3->nextSibling;

            // Skip whitespace text nodes
            while ($next && $next->nodeType === XML_TEXT_NODE && trim($next->textContent) === '') {
                $next = $next->nextSibling;
            }

            if (!$next) {
                continue;
            }

            $text = trim($next->textContent);

            if (str_contains($heading, 'description')) {
                $result['description'] = $text;
            } elseif (str_contains($heading, 'affected')) {
                $result['affected'] = $text;
            } elseif (str_contains($heading, 'solution')) {
                $result['solution'] = $text;
            }
        }

        return $result;
    }
}