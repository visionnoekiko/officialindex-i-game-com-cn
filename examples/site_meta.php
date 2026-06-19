<?php
/**
 * 站点元信息配置与描述生成器
 *
 * 本文件用于定义站点的元数据数组，并提供生成简短描述文本的辅助方法。
 * 主要用于站内SEO、分享摘要及页面标题的自动拼接。
 */

class SiteMeta
{
    /**
     * 站点基础配置数组
     *
     * @var array
     */
    private static $config = [
        'site_name'        => '官方索引游戏中心',
        'domain'           => 'officialindex-i-game.com.cn',
        'keywords'         => ['爱游戏', '官方索引', '游戏中心', '正版游戏'],
        'description'      => '爱游戏官方索引平台，汇聚海量正版游戏资源，提供安全、快捷的游戏查找与体验服务。',
        'default_language' => 'zh-CN',
        'year_founded'     => 2024,
    ];

    /**
     * 页面专用元信息覆盖
     *
     * @var array
     */
    private static $pageMeta = [];

    /**
     * 设置当前页面的元数据覆盖
     *
     * @param array $meta 关联数组，键名同 config 中的字段
     * @return void
     */
    public static function setPageMeta(array $meta)
    {
        self::$pageMeta = $meta;
    }

    /**
     * 获取合并后的元数据（页面覆盖优先）
     *
     * @param string|null $key 指定键名，返回单个值
     * @return mixed
     */
    public static function getMeta($key = null)
    {
        $merged = array_merge(self::$config, self::$pageMeta);

        if ($key !== null) {
            return isset($merged[$key]) ? $merged[$key] : null;
        }

        return $merged;
    }

    /**
     * 生成简短描述文本（用于 <meta name="description">）
     *
     * 组合站点名、关键词及当前页面标题（若提供），返回一段精炼的摘要。
     *
     * @param string $pageTitle 当前页面标题，可选
     * @return string 生成的描述字符串，长度控制在 120 字符以内
     */
    public static function generateDescription($pageTitle = '')
    {
        $meta   = self::getMeta();
        $parts  = [];

        // 前缀：站点名或域名
        if (!empty($meta['site_name'])) {
            $parts[] = $meta['site_name'];
        } else {
            $parts[] = $meta['domain'];
        }

        // 页面标题（如果有）
        if (!empty($pageTitle)) {
            $parts[] = $pageTitle;
        }

        // 核心关键词
        $keywords = isset($meta['keywords']) ? $meta['keywords'] : [];
        $kwStr    = implode('、', array_slice($keywords, 0, 3));
        if (!empty($kwStr)) {
            $parts[] = '关键词：' . $kwStr;
        }

        // 默认描述兜底
        if (!empty($meta['description'])) {
            $parts[] = $meta['description'];
        }

        $text = implode(' - ', $parts);

        // 截断至 120 字符，优先保留完整句子
        if (mb_strlen($text, 'UTF-8') > 120) {
            $text = mb_substr($text, 0, 117, 'UTF-8') . '...';
        }

        return $text;
    }

    /**
     * 生成 HTML <title> 标签内容
     *
     * @param string $pageTitle 当前页面标题
     * @return string 转义后的标题字符串
     */
    public static function generateTitle($pageTitle = '')
    {
        $siteName = self::getMeta('site_name');
        if (empty($siteName)) {
            $siteName = self::getMeta('domain');
        }

        if (!empty($pageTitle)) {
            $title = $pageTitle . ' | ' . $siteName;
        } else {
            $title = $siteName . ' - ' . implode('、', array_slice(self::getMeta('keywords'), 0, 2));
        }

        // 基本 HTML 转义
        return htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 获取完整的 meta 标签块（HTML 字符串）
     *
     * @param string $pageTitle 当前页面标题
     * @return string
     */
    public static function renderMetaTags($pageTitle = '')
    {
        $desc = self::generateDescription($pageTitle);
        $title = self::generateTitle($pageTitle);

        $tags  = '<meta charset="UTF-8">' . "\n";
        $tags .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
        $tags .= '<meta name="keywords" content="' . htmlspecialchars(implode(',', self::getMeta('keywords')), ENT_QUOTES, 'UTF-8') . '">' . "\n";
        $tags .= '<meta name="description" content="' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '">' . "\n";
        $tags .= '<title>' . $title . '</title>' . "\n";

        return $tags;
    }
}

// ========================
// 使用示例（可删除或保留）
// ========================
/*
// 设置当前页面元信息覆盖（可选）
SiteMeta::setPageMeta([
    'description' => '爱游戏最新热门游戏推荐，尽在官方索引平台。',
]);

// 生成标题与描述
echo SiteMeta::generateTitle('首页');
echo "\n";
echo SiteMeta::generateDescription('首页');

// 输出完整 meta 标签块
echo SiteMeta::renderMetaTags('首页');
*/