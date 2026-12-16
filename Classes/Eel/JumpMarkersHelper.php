<?php

namespace CodeQ\JumpMarkers\Eel;

use Carbon\Eel\EelHelper\StringHelper as CarbonStringHelper;
use Neos\ContentRepository\Domain\Model\NodeInterface;
use Neos\Eel\Helper\StringHelper;
use Neos\Eel\ProtectedContextAwareInterface;

class JumpMarkersHelper implements ProtectedContextAwareInterface
{
    /**
     * The anchor id of a node: its sectionId, else a slug of its jumpMarkerTitle.
     * CodeQ.JumpMarkers:NodeAnchorId renders it, and links to the node use it as URI fragment.
     */
    public function nodeAnchorId(?NodeInterface $node): string
    {
        if ($node === null) {
            return '';
        }

        $sectionId = $node->getProperty('sectionId');
        if (is_string($sectionId) && $sectionId !== '') {
            return $sectionId;
        }

        return $this->slugFromTitle((string)$node->getProperty('jumpMarkerTitle'));
    }

    private function slugFromTitle(string $title): string
    {
        $string = new StringHelper();

        $slug = $string->replace($title, '&nbsp;', '-');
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
