<?php

namespace CodeQ\JumpMarkers\Eel;

use Carbon\Eel\EelHelper\StringHelper as CarbonStringHelper;
use Neos\ContentRepository\Domain\Model\NodeInterface;
use Neos\Eel\Helper\StringHelper;
use Neos\Eel\ProtectedContextAwareInterface;

class JumpMarkersHelper implements ProtectedContextAwareInterface
{
    /**
     * The RegularExpressionValidator of sectionId in NodeTypes.Mixin.SectionConfiguration.yaml.
     * Automatic translation bypasses it, so a translated sectionId may contain spaces.
     */
    private const VALID_SECTION_ID = '/^[a-z][a-z0-9\-]*$/i';

    /**
     * The anchor id of a node: its sectionId, else a slug of its jumpMarkerTitle.
     * A sectionId the validator would reject becomes a slug, too.
     * Render it as id, because links to the node use it as URI fragment.
     */
    public function nodeAnchorId(?NodeInterface $node): string
    {
        if ($node === null) {
            return '';
        }

        $sectionId = $node->getProperty('sectionId');
        if (is_string($sectionId) && $sectionId !== '') {
            return preg_match(self::VALID_SECTION_ID, $sectionId) === 1 ? $sectionId : $this->slug($sectionId);
        }

        return $this->slug((string)$node->getProperty('jumpMarkerTitle'));
    }

    private function slug(string $text): string
    {
        $string = new StringHelper();

        $slug = $string->replace($text, '&nbsp;', '-');
        $slug = $string->stripTags($string->pregReplace($slug, '/<[^>]*>/', '-'));
        $slug = $string->trim($string->toLowerCase($string->crop($slug, 100)));
        $slug = (new CarbonStringHelper())->urlize($slug);

        return $string->pregReplace($slug, '/^.*?([a-z].*)$/', '$1');
    }

    /**
     * @param string $methodName
     * @return bool
     */
    public function allowsCallOfMethod($methodName)
    {
        return $methodName === 'nodeAnchorId';
    }
}
