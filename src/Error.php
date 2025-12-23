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
 * Error
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class Error
{
    private string $message;
    /**
     * @var list<ErrorLocation>|null
     */
    private ?array $locations = null;
    /**
     * @var list<string>|null
     */
    private ?array $path = null;
    private ?stdClass $extensions = null;

    public function __construct(string $message)
    {
        $this->message = $message;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return list<ErrorLocation>|null
     */
    public function getLocations(): ?array
    {
        return $this->locations;
    }

    /**
     * @param list<ErrorLocation> $locations
     */
    public function setLocations(array $locations): void
    {
        $this->locations = $locations;
    }

    /**
     * @return list<string>|null
     */
    public function getPath(): ?array
    {
        return $this->path;
    }

    /**
     * @param list<string> $path
     */
    public function setPath(array $path): void
    {
        $this->path = $path;
    }

    public function getExtensions(): ?stdClass
    {
        return $this->extensions;
    }

    public function setExtensions(stdClass $extensions): void
    {
        $this->extensions = $extensions;
    }

    public static function fromObject(stdClass $error): self
    {
        $result = new self($error->message ?? 'Unknown error');

        if (isset($error->locations) && is_array($error->locations)) {
            $locations = [];
            foreach ($error->locations as $item) {
                if (!$item instanceof stdClass) {
                    continue;
                }

                $locations[] = ErrorLocation::fromObject($item);
            }

            $result->setLocations($locations);
        }

        if (isset($error->path) && is_array($error->path)) {
            $path = [];
            foreach ($error->path as $item) {
                if (!is_string($item)) {
                    continue;
                }

                $path[] = $item;
            }

            $result->setPath($path);
        }

        if (isset($error->extensions) && $error->extensions instanceof stdClass) {
            $result->setExtensions($error->extensions);
        }

        return $result;
    }
}
