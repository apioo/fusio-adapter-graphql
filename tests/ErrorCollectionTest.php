<?php
/*
 * Fusio
 * A web-application to create dynamically RESTful APIs
 *
 * Copyright (C) 2015-2022 Christoph Kappestein <christoph.kappestein@gmail.com>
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

namespace Fusio\Adapter\GraphQL\Tests;

use Fusio\Adapter\GraphQL\Adapter;
use Fusio\Adapter\GraphQL\ErrorCollection;
use Fusio\Adapter\GraphQL\ErrorLocation;
use Fusio\Engine\Test\AdapterTestCase;
use PHPUnit\Framework\TestCase;
use PSX\Json\Parser;

/**
 * ErrorCollectionTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class ErrorCollectionTest extends TestCase
{
    public function testErrorCollection(): void
    {
        $json = <<<'JSON'
[
  {
    "message": "Cannot query field \"width\" on type \"Starship\". Did you mean \"id\"?",
    "locations": [
      {
        "line": 3,
        "column": 5
      }
    ]
  }
]
JSON;

        $data = Parser::decode($json);

        $this->assertIsArray($data);

        $collection = ErrorCollection::fromArray($data);

        $this->assertInstanceOf(ErrorCollection::class, $collection);
        $this->assertEquals('Cannot query field "width" on type "Starship". Did you mean "id"?', $collection->getFirstMessage());
        $this->assertEquals(1, count($collection));
        $this->assertIsArray($collection->get(0)?->getLocations());
        $this->assertInstanceOf(ErrorLocation::class, $collection->get(0)->getLocations()[0]);
        $this->assertEquals(3, $collection->get(0)->getLocations()[0]->getLine());
        $this->assertEquals(5, $collection->get(0)->getLocations()[0]->getColumn());
    }
}
