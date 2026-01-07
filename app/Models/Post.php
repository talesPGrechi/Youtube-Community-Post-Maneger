<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    //

    protected $table = "posts";

    protected $fillable = [
        'channel_id',
        'text',
        'yt_post_id',
        'data',
        'videoId',
        'channelHandle',
        'channelThumbnail',
        'image'
    ];

    protected function getDataAttribute($value)
    {
        
        $created_at = Carbon::parse($this->attributes['created_at']);
        $created_at->add($value);
        
        return $created_at->diffForHumans(Carbon::now(),[ 'parts' => 2, 'syntax' => CarbonInterface::DIFF_ABSOLUTE, 'minimumUnit' => 'minute']);
    }

    public function channel(): BelongsTo{
        return $this->belongsTo(Channel::class);
    }
}
