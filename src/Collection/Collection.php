<?php
/*
 * This file is part of the Osynapsy package.
 *
 * (c) Pietro Celeste <p.celeste@osynapsy.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Osynapsy\ActiveRecord\Collection;

class Collection implements Iterator
{
    private $collection;
    private $position;
    private $record;

    public function __construct(array $collection, $record)
    {
        $this->collection = $collection;
        $this->record = $record;
    }

    public function rewind()
    {
        $this->position = 0;
    }

    public function current()
    {
        return $this->collection[$this->position];
    }

    public function key()
    {
        return $this->position;
    }

    public function next()
    {
        if (!array_key_exists($this->position + 1, $this->collection)) {
            return false;
        }
        $this->position += 1;
        return true;
    }

    public function valid()
    {
        return isset($this->collection->getItems()[$this->position]);
    }

    public function add($element)
    {
        $this->collection[] = $element;
    }
}
