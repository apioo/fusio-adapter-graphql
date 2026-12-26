<?php
/*
 * Fusio
 * A web-application to create dynamically RESTful APIs
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace Fusio\Adapter\GraphQL\Tests\Connection;

use Fusio\Adapter\GraphQL\ClientInterface;
use Fusio\Adapter\GraphQL\Connection\GraphQL;
use Fusio\Adapter\GraphQL\Tests\GraphQLTestCase;
use Fusio\Engine\Parameters;

/**
 * GraphQLTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class GraphQLTest extends GraphQLTestCase
{
    public function testGetConnection(): void
    {
        /** @var GraphQL $connection */
        $connection = $this->getConnectionFactory()->factory(GraphQL::class);

        $config = new Parameters([
            'url' => 'https://graphql-demo-v2.now.sh/',
        ]);

        $client = $connection->getConnection($config);

        $this->assertInstanceOf(ClientInterface::class, $client);
    }
}
