<?php

declare(strict_types=1);

namespace App\QueryBuilders;

use App\Models\ContentBlock;
use Illuminate\Database\Eloquent\Builder;

final class ContentBlockQueryBuilder extends Builder
{
    public final function bySection(string $section): self
    {
        return $this->where(ContentBlock::SECTION, $section);
    }

    public final function bySections(array $sections): self
    {
        return $this->whereIn(ContentBlock::SECTION, $sections);
    }

    public final function byKey(string $key): self
    {
        return $this->where(ContentBlock::KEY, $key);
    }

    public final function ordered(): self
    {
        return $this->orderBy(ContentBlock::SORT_ORDER)->orderBy(ContentBlock::KEY);
    }
}
