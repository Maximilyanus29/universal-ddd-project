<?php

require_once "../vendor/autoload.php";


use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;


$route = new Route('/blog/{slug}', ['_controller' => \src\app\usecases\pages\About::class]);
$routes = new RouteCollection();
$routes->add('blog_show', $route);

$context = new RequestContext();

// Routing can match routes with incoming requests
$matcher = new UrlMatcher($routes, $context);
$parameters = $matcher->match('/blog/lorem-ipsum');


dd($route, $routes, $matcher, $parameters);



// $parameters = [
//     '_controller' => 'App\Controller\BlogController',
//     'slug' => 'lorem-ipsum',
//     '_route' => 'blog_show'
// ]

// Routing can also generate URLs for a given route
//$generator = new UrlGenerator($routes, $context);
//$url = $generator->generate('blog_show', [
//    'slug' => 'my-blog-post',
//]);
// $url = '/blog/my-blog-post'