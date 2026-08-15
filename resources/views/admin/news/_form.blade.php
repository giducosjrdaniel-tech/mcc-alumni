@php $article = $news ?? null; @endphp

<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-body">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="news_title" class="form-control" required
                           value="{{ old('news_title', $article?->news_title) }}">
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="news_author" class="form-control"
                           value="{{ old('news_author', $article?->news_author ?? auth('admin')->user()->full_name) }}">
                </div>
                <div class="form-group">
                    <label>Content *</label>
                    <textarea name="news_description" id="editor" class="form-control" rows="12" required>{{ old('news_description', $article?->news_description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-info">
            <div class="box-header with-border"><h3 class="box-title">Cover Image</h3></div>
            <div class="box-body">
                @if ($article?->image_url)
                    <img src="{{ $article->image_url_full }}" class="img-responsive" style="margin-bottom:10px" alt="">
                @endif
                <input type="file" name="image" accept="image/*">
                <p class="help-block">JPG, PNG or GIF up to 8 MB.</p>
            </div>
            <div class="box-footer text-right">
                <a href="{{ route('admin.news.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>CKEDITOR.replace('editor');</script>
@endpush
