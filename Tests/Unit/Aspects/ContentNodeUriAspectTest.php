<?php

namespace CodeQ\JumpMarkers\Tests\Unit\Aspects;

use CodeQ\JumpMarkers\Aspects\ContentNodeUriAspect;
use Neos\ContentRepository\Domain\Model\NodeInterface;
use Neos\Flow\Aop\Advice\AdviceChain;
use Neos\Flow\Aop\JoinPoint;
use Neos\Flow\Aop\JoinPointInterface;
use Neos\Flow\Mvc\Routing\UriBuilder;
use Neos\Flow\Tests\UnitTestCase;

class ContentNodeUriAspectTest extends UnitTestCase
{
    /**
     * @test
     */
    public function contentNodeWithATitleOnlyIsLinkedOnItsDocumentWithTheSlugOfTheTitleAsFragment(): void
    {
        $contentNode = $this->createMock(NodeInterface::class);
        $contentNode->method('getProperty')->willReturnMap([
            ['sectionId', null],
            ['jumpMarkerTitle', 'Verhalten bei Kontakt'],
        ]);
        $documentNode = $this->createMock(NodeInterface::class);
        $section = '';
        $uriBuilder = $this->createMock(UriBuilder::class);
        $uriBuilder->method('getSection')->willReturnCallback(function () use (&$section) {
            return $section;
        });
        $uriBuilder->method('setSection')->willReturnCallback(function ($newSection) use (&$section, $uriBuilder) {
            $section = $newSection;
            return $uriBuilder;
        });
        $uriBuiltFor = [];
        $adviceChain = $this->createMock(AdviceChain::class);
        $adviceChain->method('proceed')->willReturnCallback(function (JoinPointInterface $joinPoint) use (&$section, &$uriBuiltFor) {
            $uriBuiltFor = [$joinPoint->getMethodArgument('controllerArguments')['node'], $section];
            return '/document#' . $section;
        });
        $joinPoint = new JoinPoint($uriBuilder, UriBuilder::class, 'uriFor', ['controllerArguments' => ['node' => $contentNode]], $adviceChain);

        $uri = (new ContentNodeUriAspect())->generateUriForNode($joinPoint, $documentNode, $contentNode);

        self::assertSame([$documentNode, 'verhalten-bei-kontakt'], $uriBuiltFor);
        self::assertSame('/document#verhalten-bei-kontakt', $uri);
    }
}
