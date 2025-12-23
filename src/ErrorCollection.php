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

namespace Fusio\Adapter\GraphQL;

use stdClass;

/**
 * ErrorCollection
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 *
 * @extends \ArrayObject<int, Error>
 */
class ErrorCollection extends \ArrayObject
{
    public function getFirstMessage(): string
    {
        return $this->offsetGet(0)?->getMessage() ?? 'An unknown error occurred';
    }

    public function get(int $index): ?Error
    {
        return $this->offsetGet($index);
    }

    /**
     * @param array<mixed, mixed> $errors
     */
    public static function fromArray(array $errors): self
    {
        $result = [];
        foreach ($errors as $error) {
            if (is_array($error)) {
                $error = (object) $error;
            }

            if (!$error instanceof stdClass) {
                continue;
            }

            $result[] = Error::fromObject($error);
        }

        return new self($result);
    }
}
