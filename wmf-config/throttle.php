<?php
# WARNING: This file is publicly viewable on the web. Do not put private data here.

# Initialize the array. Append to that array to add a throttle
$wmgThrottlingExceptions = [];

# $wmgThrottlingExceptions is an array of arrays of parameters:
#  'from'  => date/time to start raising account creation throttle
#  'to'    => date/time to stop
#
# Optional arguments can be added to set the value or restrict by client IP
# or project dbname. Options are:
#  'value'  => new value for $wgAccountCreationThrottle (default: 50 per day)
#  'tempaccountvalue' => new value for $wgTempAccountCreationThrottle
#    (default: 6 per day)
#  'IP'     => client IP as given by WebRequest::getIP() or array (default: any IP)
#  'range'  => alternatively, the client IP CIDR ranges or array (default: any range)
#  'dbname' => a $wgDBname or array of dbnames to compare to
#             (eg. enwiki, metawiki, frwikibooks, eswikiversity)
#             Note that the limit is for the total number of account
#             creations on all projects. (default: any project)
# Example:
# $wmgThrottlingExceptions[] = [
# 'from'   => '2016-01-01T00:00 +0:00',
# 'to'     => '2016-02-01T00:00 +0:00',
# 'IP'     => '123.456.78.90',
# 'dbname' => [ 'xxwiki', etc. ],
# 'value'  => 100,
# 'tempaccountvalue' => 50,
# ];
## Add throttling definitions below.
#
## If you are adding a throttle exception with a 'from' time that is less than
## 72 hours in advance, you will also need to manually clear a cache after
## deploying your change to this file!
## https://wikitech.wikimedia.org/wiki/Increasing_account_creation_threshold

// T447541: Lift IP cap for edit-a-thon
$wmgThrottlingExceptions[] = [
	'from'   => '2026-12-15T10:00 +08:00',
	'to'     => '2026-12-17T18:00 +08:00',
	'IP'     => '203.116.142.226',
	'dbname' => [ 'enwiki', 'commonswiki', 'wikidatawiki' ],
	'value'  => 40,
	'tempaccountvalue' => 40,
];

// T448757: Lift IP cap for a Wikipedia workshop
$wmgThrottlingExceptions[] = [
	'from'   => '2026-12-17T09:00 +01:00',
	'to'     => '2026-12-17T14:00 +01:00',
	'IP'     => [ '147.231.27.236', '147.231.11.250', '147.231.11.254', '147.231.11.253' ],
	'dbname' => [ 'cswiki', 'commonswiki', 'wikidatawiki' ],
	'value'  => 40,
	'tempaccountvalue' => 40,
];

## Add throttling definitions above.
