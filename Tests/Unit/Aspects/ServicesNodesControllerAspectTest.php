<?php

namespace CodeQ\JumpMarkers\Tests\Unit\Aspects;

use CodeQ\JumpMarkers\Aspects\ServicesNodesControllerAspect;
use Neos\ContentRepository\Domain\Service\Context;
use Neos\ContentRepository\Domain\Service\ContextFactoryInterface;
use Neos\ContentRepository\Domain\Service\NodeTypeManager;
use Neos\Flow\Aop\Advice\AdviceChain;
use Neos\Flow\Aop\JoinPoint;
use Neos\Flow\Mvc\View\ViewInterface;
use Neos\Flow\Tests\UnitTestCase;
use Neos\Neos\Controller\Service\NodesController;
use Neos\Neos\Domain\Service\NodeSearchServiceInterface;

class ServicesNodesControllerAspectTest extends UnitTestCase
{
    /**
     * @test
     */
    public function searchIsFilteredWhenTheSectionConfigurationIsTheFirstNodeType(): void
    {
        $aspect = new ServicesNodesControllerAspect();
        $nodeTypeManager = $this->createMock(NodeTypeManager::class);
        $nodeTypeManager->method('hasNodeType')->willReturn(true);
        $nodeTypeManager->method('getSubNodeTypes')->willReturn([]);
        $this->inject($aspect, 'nodeTypeManager', $nodeTypeManager);
        $nodeSearchService = $this->createMock(NodeSearchServiceInterface::class);
        $nodeSearchService->method('findByProperties')->willReturn([]);
        $this->inject($aspect, 'nodeSearchService', $nodeSearchService);
        $contextFactory = $this->createMock(ContextFactoryInterface::class);
        $contextFactory->method('create')->willReturn($this->createMock(Context::class));
        $this->inject($aspect, '_contextFactory', $contextFactory);
        $view = $this->createMock(ViewInterface::class);
        $controller = new class ($view) {
            protected $view;

            public function __construct($view)
            {
                $this->view = $view;
            }
        };
        $adviceChain = $this->createMock(AdviceChain::class);
        $joinPoint = new JoinPoint($controller, NodesController::class, 'indexAction', [
            'searchTerm' => 'Kontakt',
            'nodeIdentifiers' => [],
            'workspaceName' => 'live',
            'dimensions' => [],
            'nodeTypes' => ['CodeQ.JumpMarkers:Mixin.SectionConfiguration', 'Neos.Neos:Document'],
            'contextNode' => null,
        ], $adviceChain);

        $adviceChain->expects(self::never())->method('proceed');
        $view->expects(self::once())->method('assign')->with('nodes', []);

        $aspect->filterSectionConfigurationsWithoutTitleAndId($joinPoint);
    }
}
