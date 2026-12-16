<?php

namespace CodeQ\JumpMarkers\Tests\Unit\Eel;

use CodeQ\JumpMarkers\Eel\JumpMarkersHelper;
use Neos\ContentRepository\Domain\Model\NodeInterface;
use Neos\Flow\Tests\UnitTestCase;

class JumpMarkersHelperTest extends UnitTestCase
{
    public function nodeAnchorIdExamples(): iterable
    {
        yield 'sectionId wins over the title' => ['schwerpunkt-beratung', 'Schwerpunkt-Beratung', 'schwerpunkt-beratung'];
        yield 'sectionId is kept as it is' => ['Behoerdengaenge', 'Behördengänge', 'Behoerdengaenge'];
        yield 'translated sectionId with spaces' => ['module overview', 'Module overview', 'module-overview'];
        yield 'translated sectionId with diacritics' => ['îngrijire mobilă', 'Îngrijire mobilă', 'ingrijire-mobila'];
        yield 'title only' => [null, 'Verhalten bei Kontakt', 'verhalten-bei-kontakt'];
        yield 'empty sectionId' => ['', 'Verhalten bei Kontakt', 'verhalten-bei-kontakt'];
        yield 'umlauts and sharp s' => [null, 'Preisträger:innen in Privatstraßen', 'preistraeger-innen-in-privatstrassen'];
        yield 'markup' => [null, '<span lang="en">Compliance</span>-Richtlinie', 'compliance-richtlinie'];
        yield 'entities' => [null, 'Überblick &amp;&nbsp;Musizierstunden&nbsp;', 'ueberblick-amp-musizierstunden'];
        yield 'must start with a letter' => [null, '2. Schritt', 'schritt'];
        yield 'neither title nor sectionId' => [null, '', ''];
    }

    /**
     * @test
     * @dataProvider nodeAnchorIdExamples
     */
    public function nodeAnchorIdIsTheValidSectionIdOrASlug(?string $sectionId, string $jumpMarkerTitle, string $expectedAnchorId): void
    {
        $node = $this->createMock(NodeInterface::class);
        $node->method('getProperty')->willReturnMap([
            ['sectionId', $sectionId],
            ['jumpMarkerTitle', $jumpMarkerTitle],
        ]);

        $anchorId = (new JumpMarkersHelper())->nodeAnchorId($node);

        self::assertSame($expectedAnchorId, $anchorId);
    }
}
