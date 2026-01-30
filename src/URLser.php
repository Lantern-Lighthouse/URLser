<?php

namespace URLser;

class URLser
{
    const TopLevelDomains = "abogado|ac|ad|ae|af|ag|ai|al|am|ao|aq|ar|arpa|arte|as|at|au|aw|ax|az|ba|bb|bd|be|bf|bg|bh|bi|bj|bm|bn|bo|bom|bq|br|bs|bt|bw|by|bz|ca|casa|cc|cd|cf|cg|ci|ck|cl|clinique|cm|cn|co|com|cr|cu|cv|cw|cx|cy|cz|de|desi|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|epost|er|es|et|eu|fi|fj|fk|fm|fo|fr|futbol|ga|gd|ge|gf|gg|gh|gi|gl|gm|gmbh|gn|gov|gp|gq|gr|gratis|gs|gt|gu|gw|gy|haus|hk|hm|hn|hoteles|hr|ht|hu|ch|id|ie|il|im|immo|immobilien|in|int|io|iq|ir|is|it|je|jetzt|jm|jo|jp|juegos|kaufen|ke|kg|kh|ki|kinder|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|ltda|lu|luxe|lv|ly|ma|maison|mc|md|me|mg|mh|mil|mk|ml|mm|mn|mo|moda|moi|mp|mq|mr|ms|mt|mu|mv|mw|mx|my|mz|na|nc|ne|net|nf|ng|ni|nl|no|np|nr|nu|nz|om|org|pa|passangens|pe|pf|pg|ph|pk|pl|pm|pn|pr|ps|pt|pw|py|qa|re|reise|reisen|ren|ro|rs|rsvp|ru|rw|sa|sarl|sb|sc|sd|se|sg|sh|shiksha|shouji|schule|si|sk|sl|sm|sn|so|soy|sr|ss|st|su|sv|sx|sy|sz|tc|td|tf|tg|th|tienda|tj|tk|tl|tm|tn|to|tr|tt|tushu|tv|tw|tz|ua|ug|uk|uno|us|uy|uz|va|vc|ve|versicherung|vg|vi|viajes|vn|voto|vu|vuelos|wanggou|weibo|wf|ws|xihuan|xin|ye|yt|za|zm|zw";

    /**
     * Parse URL to subdomain and domain
     * 
     * @param string $address Address to parse
     * @return array
     */
    public static function parseDomain(string $address): array
    {
        $parsed = parse_url($address);
        $host = $parsed['host'];
        $parts = self::splitDomain($host);
        return array($parts[0], $parts[1]);
    }

    /**
     * Parse domain to subdomain, domain, and top-level-domain
     * 
     * @param mixed $host Hostname from URL
     * @param string $TLDs List of top-level-domains
     * @return string[]
     */
    private static function splitDomain($host, string $TLDs = self::TopLevelDomains): array
    {
        $parts = explode('.', $host);
        $index = count($parts) - 1;

        if ($index > 0 && in_array($parts[$index - 1], explode('|', $TLDs)))
            $index--;

        if ($index === 0)
            $index++;

        $subdomain = implode('.', array_slice($parts, 0, $index - 1));
        $domain = $parts[$index - 1];
        $tld = implode('.', array_slice($parts, $index));

        return array($subdomain, $domain, $tld);
    }

    /**
     * Get page content from url
     * 
     * @param string $url From which site get the content
     * @return bool|string
     */
    private static function fileGetContentsCurl(string $url): bool|string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        $data = curl_exec($ch);
        unset($ch);
        return $data;
    }

    /**
     * Get page name using URL
     * 
     * @param string $url From which site get the name
     * @return mixed
     */
    public static function getPageName(string $url): mixed
    {
        $html = self::fileGetContentsCurl($url);
        preg_match('/<title>(.+)<\/title>/', $html, $matches);
        if (empty($matches))
            return false;
        return $matches[1];
    }

    /**
     * Split text into pieces and sanitize it from unwanted characters
     * 
     * @param string $text Text to split
     * @return mixed
     */
    private static function extractTextParts(string $text): mixed 
    {
        preg_match_all('/[\p{L}\p{N}]+/u', $text, $matches);
        return $matches[0];
    }

    /**
     * Split text and return pieces in lowercase
     * 
     * @param string $text Text to split
     * @return string[]
     */
    public static function extractTextPartsLowercase(string $text): array
    {
        $parts = self::extractTextParts($text);
        return array_map('strtolower', $parts);
    }

    /**
     * Split text and return only those, that matches the minimal length
     * 
     * @param string $text Text to split
     * @param int $minLength Mimimal length of a text piece
     * @return array
     */
    public static function extractTextPartsWithMinLength(string $text, int $minLength = 2): array
    {
        $parts = self::extractTextParts($text);
        return array_filter($parts, function ($part) use ($minLength) {
            return mb_strlen($part) >= $minLength;
        });
    }

    /**
     * Split text and return only unique pieces
     * @param string $text Text to split
     * @return array
     */
    public static function extractTextPartsUnique(string $text): array
    {
        $parts = self::extractTextParts($text);
        return array_unique(array_map('strtolower', $parts));
    }
}
