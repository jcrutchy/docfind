<?php
declare(strict_types=1);
namespace DocFind;
final class ExtractorRegistry
{
    private array $extractors = [];

    public function register(string $extension, object $extractor): void
    {
        $this->extractors[strtolower($extension)] = $extractor;
    }

    public function has(string $extension): bool
    {
        return isset($this->extractors[strtolower($extension)]);
    }

    public function getByExtension(string $extension): object
    {
        $extension = strtolower($extension);

        if (!$this->has($extension)) {
            throw new RuntimeException("No extractor registered for '{$extension}'");
        }

        return $this->extractors[$extension];
    }

    public function getForFile(string $filename): object
    {
        return $this->getByExtension((string)pathinfo($filename, PATHINFO_EXTENSION));
    }

    public function supportedExtensions(): array
    {
        $extensions = array_keys($this->extractors);
        sort($extensions);
        return $extensions;
    }
}
