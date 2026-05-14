<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OAT;

#[OAT\Info(
    title: 'Practice Project RIL API',
    version: '1.0.0',
    description: 'Swagger documentation for Practice Project RIL API',
    contact: new OAT\Contact(email: 'support@example.com')
)]
#[OAT\Server(
    url: '/',
    description: 'Local server'
)]
#[OAT\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Enter your bearer token in the format: Bearer <token>'
)]
#[OAT\PathItem(
    path: '/api/health',
    summary: 'Health check endpoint',
    get: new OAT\Get(
        summary: 'Health check',
        responses: [
            new OAT\Response(
                response: 200,
                description: 'OK'
            ),
        ]
    )
)]
class SwaggerController extends Controller {}
