<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articles;
use App\Models\ArticleCategory;
use App\Models\Tags;
use App\Components\Options;

class ArticlesController extends Controller
{
    private $articles;

    public function __construct(Articles $articles)
    {
        $this->articles = $articles;
    }

    public function getCategory()
    {
        $data = ArticleCategory::all();
        $options = new Options($data);
        $htmlOptions = $options->categoryOptions();
        return $htmlOptions;
    }

    public function uploadThumbnail(Request $request, $oldThumbnail = null)
    {
        if ($request->hasFile("thumbnail")) {
            $thumbnail = $request->file("thumbnail");
            $file_name = time() . "_" . $thumbnail->getClientOriginalName();
            $path = $thumbnail->storeAs("images", $file_name, "public");
            return "/storage/" . $path;
        } else {
            return $oldThumbnail;
        }
    }

    public function index(Request $request)
    {
        $query = $this->articles->with("category");
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        $articles = $query->latest("id")->paginate(5);
        $categories = ArticleCategory::all();
        return view("admin.articles.index", compact("articles", "categories"));
    }


    public function create()
    {
        $tags = Tags::all();
        $htmlOptions = $this->getCategory();
        return view("admin.articles.add", compact("htmlOptions", "tags"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "thumbnail" => "nullable|mimes:jpg,png,pdf|max:2048",
            "content" => "nullable|string",
            "category_id" => "required|integer|exists:article_categories,id",
            "tag_id" => "array",
        ]);

        // Upload thumbnail
        $thumbnailPath = $this->uploadThumbnail($request);

        // Tạo mới bài viết
        $article = $this->articles->create([
            "title" => $request->title,
            "thumbnail" => $thumbnailPath,
            "content" => $request->content,
            "category_id" => $request->category_id,
            "status" => "draft",
        ]);

        // Gắn tag (nếu có)
        if ($request->filled("tag_id")) {
            $article->tags()->sync($request->tag_id);
        }

        return redirect()->route("articles.index");
    }

    public function edit($id)
    {
        $tags = Tags::all();
        $htmlOptions = $this->getCategory();
        $articles = $this->articles->with("category")->find($id);
        return view(
            "admin.articles.edit",
            compact("articles", "htmlOptions", "tags")
        );
    }

    public function detail($id)
    {
        $articles = $this->articles->with("category")->find($id);
        $article = Articles::find($id);
        $tags = $article->tags;
        $date = \Carbon\Carbon::parse($articles->published_at);
        $time = $date->day . " tháng " . $date->month . ", " . $date->year;
        return view(
            "admin.articles.detail",
            compact("articles", "time", "tags")
        );
    }

    public function update($id, Request $request)
    {
        $article = $this->articles->findOrFail($id);

        $thumbnailPath = $this->uploadThumbnail($request, $article->thumbnail);

        $article->update([
            "title" => $request->title,
            "thumbnail" => $thumbnailPath,
            "content" => $request->content,
            "category_id" => $request->category_id,
            "status" => $article->status,
        ]);

        // Gắn tag (nếu có)
        $article->tags()->sync($request->tag_id ?? []);

        return redirect()->route("articles.index");
    }

    public function delete($id)
    {
        $article = $this->articles->find($id);

        // Xóa các comment liên quan
        $article->comments()->delete();

        // Xóa bài viết
        $article->delete();

        return redirect()->route("articles.index");
    }

    public function publish($id)
    {
        $article = Articles::findOrFail($id);
        $article->status = "published";
        $article->published_at = now();
        $article->save();

        return redirect()->route("articles.index");
    }

    public function hidden($id)
    {
        $article = Articles::findOrFail($id);
        $article->status = "hidden";
        $article->published_at = null;
        $article->save();

        return redirect()->route("articles.index");
    }

    public function show($id)
    {
        $article = $this->articles->with("category")->findOrFail($id);
        $tags = $article->tags;
        $date = \Carbon\Carbon::parse($article->published_at);
        $time = $date->day . " tháng " . $date->month . ", " . $date->year;

        // Lấy các bài viết cùng danh mục, trừ bài hiện tại
        $relatedArticles = $this->articles
            ->where("category_id", $article->category_id)
            ->where("id", "!=", $article->id)
            ->latest()
            ->take(4) // lấy 4 bài
            ->get();

        return view(
            "pages.article.show",
            compact("article", "time", "tags", "relatedArticles")
        );
    }

    public function filter(Request $request)
    {
        // Lấy danh sách categories & tags cho sidebar
        $categories = ArticleCategory::all();
        $tags = Tags::all();

        // Lấy giá trị đã chọn (nếu có)
        $selectedCategories = $request->input("categories", []);
        $selectedTags = $request->input("tags", []);

        // Query Builder cho Articles
        $query = Articles::query()->with(["category", "tags"]);

        // -------------------------
        // Lọc theo chuyên mục
        // -------------------------
        if (!empty($selectedCategories)) {
            $query->whereIn(
                "category_id",
                array_map("intval", $selectedCategories)
            );
        }

        // -------------------------
        // Lọc theo tags
        // -------------------------
        if (!empty($selectedTags)) {
            $query->whereHas("tags", function ($q) use ($selectedTags) {
                $q->whereIn("tags.id", $selectedTags);
            });
        }

        // -------------------------
        // Sắp xếp theo ngày đăng
        // -------------------------
        if ($request->filled("sort")) {
            switch ($request->sort) {
                case "date_asc":
                    $query->orderBy("published_at", "asc");
                    break;
                case "date_desc":
                    $query->orderBy("published_at", "desc");
                    break;
                default:
                    $query->latest("id"); // mặc định: mới nhất
                    break;
            }
        } else {
            $query->latest("id"); // nếu không chọn sort thì mặc định
        }

        // -------------------------
        // Lấy danh sách bài viết
        // -------------------------
        $articles = $query->paginate(12)->withQueryString();

        return view(
            "pages.news.index",
            compact(
                "articles",
                "categories",
                "tags",
                "selectedCategories",
                "selectedTags"
            )
        );
    }
}
