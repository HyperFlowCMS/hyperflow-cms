<?php
class router
{
	public $classname;
	public $params = [];
	public $title;
	public $segment;

	public function __construct()
	{
		$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		$this->segment = array_filter(explode('/', trim($path, '/')));
		$this->route($path);
	}

	private function route($path)
	{
		global $routes;
		$this->classname = '../inc/404.php';
		foreach ($routes as $pattern => $file) {
			$pattern = preg_replace('#\{id\}#', '([0-9]+)', $pattern);
			$pattern = preg_replace('#\{slug\}#', '([a-z0-9-]+)', $pattern);
			$pattern = preg_replace('#\{filename\}#', '([^/]+)', $pattern); // Добавляем поддержку {filename}
			$pattern = '#^' . str_replace('/', '\\/', $pattern) . '$#';
			error_log("Testing pattern: $pattern against path: $path");
			if (preg_match($pattern, $path, $matches)) {
				$this->classname = $file;
				$this->params = array_slice($matches, 1);
				error_log("Router matched: pattern=$pattern, path=$path, classname=$file, params=" . json_encode($this->params));
				break;
			}
		}
		error_log("Final router classname: $this->classname, params=" . json_encode($this->params));
	}
}
