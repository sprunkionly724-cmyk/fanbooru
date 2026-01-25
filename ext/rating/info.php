<?php

declare(strict_types=1);

namespace Shimmie2;

final class RatingsInfo extends ExtensionInfo
{
    public const KEY = "rating";

    public string $name = "Post Ratings";
    public array $authors = self::SHISH_AUTHOR;
    public ExtensionCategory $category = ExtensionCategory::METADATA;
    public string $description = "Allow users to rate images \"general\", \"sensitive\", \"questionable\" or \"explicit\"";
    public array $dependencies = [UserConfigEditorInfo::KEY];
    public ?string $documentation =
        "This shimmie extension provides filter:
<ul>
  <li>rating = (general|sensitive|questionable|explicit|unrated)
    <ul>
      <li>rating=g -- general images
      <li>rating=s -- sensitive images
      <li>rating=q -- questionable images
      <li>rating=e -- explicit images
      <li>rating=u -- Unknown rating
      <li>rating=gs -- general and sensitive images
      <li>rating=sq -- sensitive and questionable images
      <li>rating=qe -- questionable and explicit images
    </ul>
</ul>";
}
