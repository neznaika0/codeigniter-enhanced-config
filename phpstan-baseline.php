<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
	'message' => '#^Variable property access on \\$this\\(Tests\\\\Support\\\\Config\\\\Dashboard\\)\\.$#',
	'identifier' => 'property.dynamicName',
	'count' => 5,
	'path' => __DIR__ . '/tests/_support/Config/Dashboard.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable static method call on mixed\\.$#',
	'identifier' => 'staticMethod.dynamicName',
	'count' => 2,
	'path' => __DIR__ . '/tests/_support/Config/Dashboard.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable property access on \\$this\\(Tests\\\\Support\\\\Config\\\\Fail\\)\\.$#',
	'identifier' => 'property.dynamicName',
	'count' => 5,
	'path' => __DIR__ . '/tests/_support/Config/Fail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable static method call on mixed\\.$#',
	'identifier' => 'staticMethod.dynamicName',
	'count' => 2,
	'path' => __DIR__ . '/tests/_support/Config/Fail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable property access on \\$this\\(Tests\\\\Support\\\\Config\\\\Project\\)\\.$#',
	'identifier' => 'property.dynamicName',
	'count' => 5,
	'path' => __DIR__ . '/tests/_support/Config/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable static method call on mixed\\.$#',
	'identifier' => 'staticMethod.dynamicName',
	'count' => 2,
	'path' => __DIR__ . '/tests/_support/Config/Project.php',
];
$ignoreErrors[] = [
	'message' => '#^Dynamic call to static method PHPUnit\\\\Framework\\\\Assert\\:\\:assertSame\\(\\)\\.$#',
	'identifier' => 'staticMethod.dynamicCall',
	'count' => 17,
	'path' => __DIR__ . '/tests/src/EnhancedRegistrarTest.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
