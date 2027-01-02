# A站 Our Space 并行开发记录 — 2027-01-03

## 站点边界
- 站点：space.xo.je
- 平台：Joomla 6.1.2 + Cassiopeia child template / Our Space。
- 独立仓库：willy-demo/osj。
- A站继续使用现有 Our Space Cassiopeia 源码；禁止混入 B站 Purity III/T3 文件、位置、配置或版本。

## 当前源码基线
- 当前 authoritative source：仓库 `source/`。
- 模板版本：`0.2.6`。
- 本轮开始前的 source inventory 基线提交：`e3ee1f25f833d9ec300ff1ebc54c0b0399c0269d`（刷新源码 SHA-256 inventory）；本状态记录另行提交到 main。
- 最近的代码回归基线：Joomla 6.1.2 category-list DOM/CSS 修正，涉及 category default、article table、child-category wrapper、`media/css/content.css` 和 `test_content_presentation_contract.php`。
- 已记录的验证：对应 GitHub Actions run `53165412335` completed / success。该结果是仓库 CI 验证，不代表线上站点验收。

## 本轮审查范围
- 重新核对文章详情覆盖：`source/html/com_content/article/default.php`。
- 重新核对 Joomla 6.1.2 分类列表样式：`source/media/css/content.css`。
- 重新核对分类呈现回归契约：`source/tests/test_content_presentation_contract.php`。
- 重新核对语言切换模块契约：`source/tests/test_language_switcher_contract.php`。
- 核对模板 manifest 中 Cassiopeia 继承声明与 23 个模块位置的独立性。

## 审查结论
- 本轮未发现足以支持立即修改生产模板代码的确定性缺陷，因此没有为制造提交而改动代码。
- 分类列表仍按 Joomla 6.1.2 的语义 table 结构设计，移动端采用横向滚动；子分类使用独立容器布局。
- 文章详情仍由 Joomla 原生路由、访问级别、文章事件和模板覆盖协作；SEO alternate、日期及相邻/相关文章逻辑由独立类处理。
- 语言模块继续通过 Joomla 原生 mod_languages 输出，不在模板中伪造 Itemid。
- 23 个模块位置及模板预览测试继续保留。

## 未验证事项
- 本轮没有在真实 Joomla 6.1.2 生产环境进行浏览器、数据库、移动设备或辅助技术验收。
- 本轮没有部署，也没有修改线上站点。
- 不把静态源码审查或 CI 成功等同实机验收。

## 下一步
1. 继续检查 Joomla 6.1.2 原生文章分页、分类分页及语言切换的实际 DOM 与键盘行为。
2. 任何必要修改都必须同时更新针对性回归测试、完整 validator、安装包和 source inventory。
3. 继续维持 A/B 双站独立研发、同步记录。
