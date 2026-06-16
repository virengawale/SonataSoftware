<?php
/**
 * RepositoryInterface
 *
 * Contract for loading and persisting a collection of records, regardless
 * of where they actually live (JSON file, XML file, MySQL, anything else).
 * Services depend on this interface, not on AccessoryRepository/BeachCruiserRepository/
 * MountainBikeRepository directly, so the storage backend can be swapped per entity
 * by changing what gets passed into the service constructor — no service code changes.
 */
interface RepositoryInterface {

    /**
     * @return array
     */
    public function getAll();

    /**
     * @param array $items
     */
    public function save($items);
}
