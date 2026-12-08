<?php
# WARNING: This file is publicly viewable on the web. Do not put private data here.

# DevServices.php statically defines all service hostnames/ips
# for any service used by MediaWiki in development.
#
# Included from: ../src/ServiceConfig.php
#

# Returns an array mapping datacenter names to a mapping of services
# for a given datacenter.
return [
	'dev' => [
		'udp2log' => 'logger:8420',
		'redis_default_lock' => '',
		'etcd' => [
			'host' => 'etcd:2379',
			'protocol' => 'https'
		],
		'mediaSwiftAuth' => '',
		'mediaSwiftStore' => '',
		'sessionstore' => '',
		'echostore' => '',
		'statsd' => '',
		'irc' => [],
		'upload' => '',
		'poolcounter' => '',
		'urldownloader' => '',
		'search-chi' => '',
		'search-chi-dnsdisc' => '',
		'restbase' => '',
		'parsercache-dbs' => [],
		'parsoid' => '',
		'electron' => '',
		'mathoid' => '',
		'eventgate-analytics' => '',
		'eventgate-analytics-external' => '',
		'eventgate-main' => '',
		'linkrecommendation' => '',
		'push-notifications' => '',
		'image-suggestion' => '',
		'ipoid' => null,
		'shellbox' => null,
		'shellbox-media' => null,
		'shellbox-syntaxhighlight' => null,
		'shellbox-timeline' => null,
		'shellbox-video' => null,
		'xenon' => null,
		'xhgui' => null,
		'xhgui-pdo' => null,
		'excimer-ui-url' => '',
		'excimer-ui-server' => '',
		'chart-renderer' => null,
		'mpic' => null,
		'analytics-web' => null,
		'test-kitchen' => null,
		'data-gateway' => null,
		'linked-artifacts' => null,
	]
];
