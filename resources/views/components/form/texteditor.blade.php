@props(['editor' => 'member', 'toolbar' => 'toolbarmember', 'value' => '', 'name' => '', 'required' => true, 'size' => true,'bold' => true,'italic' => true,'underline' => true,'strike' => true,'sub' => true, 'super' => true, 'h1' => true, 'h2' => true, 'list' => true, 'bullet' => true, 'indentmin1' => true, 'indentplus1' => true, 'link' => true, 'image' => true, 'video' => true, 'color' => true,'background' => true,'blockquote' => true,'code' => true,'alignleft' => true,'aligncenter' => true,'alignright' => true,'alignjustify' => true,])
<div class="mb-3">
        <label class="w-100">{{ $slot }} {!! $required ? '<span class="text-danger">*</span>':''!!}</label>
        <div class="toolbar-box">
            <div id="{{$toolbar}}">
                @if ($size)
                    <span class="ql-formats">
                        <select class="ql-size">
                            <option value="small">Small</option>
                            <option selected="">Normal</option>
                            <option value="large">Large</option>
                            <option value="huge">Huge</option>
                        </select>
                    </span>
                @endif
                
                <span class="ql-formats">
                    @if ($bold)<button class="ql-bold">Bold</button>@endif
                    @if ($italic)<button class="ql-italic">Italic</button>@endif
                    @if ($underline)<button class="ql-underline">Underline</button>@endif
                    @if ($strike)<button class="ql-strike">Strike</button>@endif
                    @if ($sub)<button class="ql-script" value="sub"></button>@endif
                    @if ($super)<button class="ql-script" value="super"></button>@endif
                </span>
                @if ($h1 || $h2)<span class="ql-formats">@endif
                    @if ($h1)<button class="ql-header" value="1"></button>@endif
                    @if ($h2)<button class="ql-header" value="2"></button>@endif
                @if ($h1 || $h2)</span>@endif
                @if ($list || $bullet || $indentmin1 || $indentplus1)<span class="ql-formats">@endif
                    @if ($list)<button class="ql-list" value="ordered">List</button>@endif
                    @if ($bullet)<button class="ql-list" value="bullet">Bullet</button>@endif
                    @if ($indentmin1)<button class="ql-indent" value="-1"></button>@endif
                    @if ($indentplus1)<button class="ql-indent" value="+1"></button>@endif
                 @if ($list || $bullet || $indentmin1 || $indentplus1)</span>@endif
                @if ($link || $image || $video || $color || $background)<span class="ql-formats">@endif
                    @if ($link)<button class="ql-link">Link</button>@endif
                    @if ($image)<button class="ql-image">Image</button>@endif
                    @if ($video)<button class="ql-video">Video</button>@endif
                    @if ($color)<select class="ql-color"></select>@endif
                    @if ($background)<select class="ql-background"></select>@endif
                @if ($link || $image || $video || $color || $background)</span>@endif
                <!-- Add more options here-->
                @if ($blockquote || $code)<span class="ql-formats">@endif
                    @if ($blockquote)<button class="ql-blockquote">Blockquote</button>@endif
                    @if ($code)<button class="ql-code-block"></button>@endif
                @if ($blockquote || $code)</span>@endif
                @if ($alignleft || $aligncenter || $alignright || $alignjustify)<span class="ql-formats">@endif
                    @if ($alignleft)<button class="ql-align" value=""></button>@endif
                    @if ($aligncenter)<button class="ql-align" value="center"></button>@endif
                    @if ($alignright)<button class="ql-align" value="right"></button>@endif
                    @if ($alignjustify)<button class="ql-align" value="justify"></button>@endif
                @if ($alignleft || $aligncenter || $alignright || $alignjustify)</span>@endif
                <span class="ql-formats">
                    <button class="ql-clean"></button>
                </span>
            </div>
            <div id="editor{{$editor}}">
                {!! $value !!}
            </div>
        </div>
        <input type="hidden" name="{{ $name }}" value="{{ $value }}" id="{{$toolbar}}-editor-area">
        @error($name)
            <span class="text-danger">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
</div>