<?php

declare(strict_types=1);

namespace MichalKanak\MessageFlowVisualizerBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * Bundle configuration definition.
 */
class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('message_flow_visualizer');
        /** @var ArrayNodeDefinition $root */
        $root = $treeBuilder->getRootNode();

        $children = $root->children();
        $children->booleanNode('enabled')
            ->defaultTrue()
            ->info('Enable or disable message flow tracking');

        $storage = $children->arrayNode('storage')->addDefaultsIfNotSet()->children();
        $storage->enumNode('type')
            ->values(['filesystem', 'doctrine', 'redis', 'memory'])
            ->defaultValue('filesystem')
            ->info('Storage backend for flow data');
        $storage->scalarNode('path')
            ->defaultValue('%kernel.project_dir%/var/message_flow')
            ->info('Path for filesystem storage');
        $storage->scalarNode('connection')
            ->defaultValue('default')
            ->info('Connection name for doctrine/redis storage');

        $sampling = $children->arrayNode('sampling')
            ->addDefaultsIfNotSet()
            ->info('Sampling configuration - when enabled, only a percentage of flows are tracked')
            ->children();
        $sampling->booleanNode('enabled')
            ->defaultFalse()
            ->info('Enable sampling mode');
        $sampling->floatNode('rate')
            ->defaultValue(0.01)
            ->min(0.0)
            ->max(1.0)
            ->info('Sampling rate (0.01 = 1% of flows)');

        $cleanup = $children->arrayNode('cleanup')->addDefaultsIfNotSet()->children();
        $cleanup->integerNode('retention_days')
            ->defaultValue(7)
            ->min(1)
            ->info('Number of days to keep flow data');

        $children->integerNode('slow_threshold_ms')
            ->defaultValue(500)
            ->min(1)
            ->info('Threshold in milliseconds to mark a flow as slow');

        return $treeBuilder;
    }
}
