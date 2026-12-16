<?php

use Wikimedia\MWConfig\ClusterConfig;

if ( !defined( 'MEDIAWIKI' ) ) {
	exit( 1 );
}

$wgPoolCounterConf = [
	'ArticleView' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 2,
		'maxqueue' => 100,
		// T250248
		'fastStale' => true,
	],
	'CirrusSearch-Search' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 200,
		'maxqueue' => 200,
	],
	// Limits access to dedicated semantic search cluster (T413969)
	'CirrusSearch-Semantic' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 10,
		'maxqueue' => 30,
	],
	// Software tries to recognize sources of external automation, such as GAE,
	// AWS, browser automation, etc. and give them a separate pool so they
	// can cap out without interfering with interactive users.
	'CirrusSearch-Automated' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 30,
		'maxqueue' => 35,
	],
	// Trust ~>= D queries to commonswiki using mediasearch
	// 55 nodes * 42 cpus, giving 20% of chi cores capacity to this bucket:
	// 0.20 * 55 (nodes) * 48 (cpus) / 32 (shards) ~= 16
	'CirrusSearch-Automated-MediaSearch' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 5,
		'workers' => 16,
		'maxqueue' => 20,
	],
	// Super common and mostly fast
	'CirrusSearch-Prefix' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 32,
		'maxqueue' => 40,
	],
	// Super common and mostly fast, replaces Prefix (eventually)
	'CirrusSearch-Completion' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 432,
		'maxqueue' => 450,
	],
	// Pool counter for expensive full text searches such as regex
	// and deepcat.
	'CirrusSearch-ExpensiveFullText' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 60,
		'workers' => 10,
		'maxqueue' => 15,
	],
	// These are very expensive and incredibly common at more than 5M per hour
	// before varnish caching. If the somehow the cache hit rate drops this
	// protects the cluster
	// NOTE: This is an increase from typical sizing to handle the expected
	// empty more_like cache on switchover from eqiad->codfw.
	'CirrusSearch-MoreLike' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 5,
		'workers' => 150,
		'maxqueue' => 175,
	],
	// Search requests federated via the WDQS mwapi service (T442824)
	'CirrusSearch-WDQS' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 5,
		'workers' => 5,
		'maxqueue' => 10,
	],
	'FileRender' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 8,
		'workers' => 2,
		'maxqueue' => 100
	],
	'FileRenderExpensive' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 8,
		'workers' => 2,
		'slots' => 8,
		'maxqueue' => 100
	],
	// Can be expensive (T370621)
	'GeoData_spatial_search' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 15,
		'maxqueue' => 50
	],
	'SpecialContributions' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 2,
		'maxqueue' => 25,
	],
	'TranslateFetchTranslators' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 8,
		'workers' => 1,
		'slots' => 16,
		'maxqueue' => 20,
	],
	'WikiLambdaFunctionCall' => [
		'class' => 'PoolCounter_Client',
		'timeout' => 1,
		'workers' => 2,
		'maxqueue' => 5,
		'slots' => 50,
	],
];

if ( !ClusterConfig::getInstance()->isInternalApi() ) {
	// Enable cirrusbuilddoc poolcounter protection only on non internal
	// API clusters (T401220).
	// Once the NetworkSession extension (T373826) is stable enough without
	// a risk to get disabled again this section can be added
	// unconditionnaly and moved to the array declaration above.
	$wgPoolCounterConf['CirrusSearch-QueryBuildDocument'] = [
		'class' => 'PoolCounter_Client',
		'timeout' => 15,
		'workers' => 10,
		'maxqueue' => 50,
	];
}

$wgPoolCountClientConf = [
	'servers' => $wmgLocalServices['poolcounter'],
	'timeout' => 0.5,
	'connect_timeout' => 0.01
];
