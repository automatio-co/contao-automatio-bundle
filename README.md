# Automatio for Contao

Research in the Contao back end. The bundle adds the module "Research" where the [Automatio](https://automatio.ai) agent can:

- **Research a question**: it searches the web, opens pages and answers with the sources.
- **Write a draft**: an article about your topic. One click saves it as unpublished news.
- **Check a text**: which statements do public sources confirm or contradict?
- **Read a page**: the text of one public page.

It is for editors who research on the web before they write. It needs an API key of an Automatio account; each use spends credits of that account. The module speaks English and German.

![The research module](docs/panel.png)

## Install

Search for "automatio" in the Contao Manager, or:

```bash
composer require automatio/contao-automatio-bundle
```

Tested in a browser with Contao 6.0 on PHP 8.4 and Contao 5.3 on PHP 8.2.

## Set up

1. Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys). Switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card.
2. Add it to the file `.env.local` of the site and clear the cache:

```
AUTOMATIO_API_KEY=aut_...
```

3. Switch on the module "Research" in the user groups that may use it. Administrators have it already.

Drafts are saved in the first news archive the person may write in, or in the one you name with `AUTOMATIO_NEWS_ARCHIVE=<id>`. They need the news extension of Contao (`contao/news-bundle`), which the managed edition has. A person can read only the tasks they started.

## Good to know

- A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, and you can leave the module and come back.
- What you type in the module is sent to automatio.ai, nothing else from your site. See the [privacy policy](https://automatio.ai/privacy). Prices are in the [API documentation](https://automatio.ai/api-docs).
- An AI writes the answers. Check the sources before you publish. HTML and insert tags in an answer are saved as text.

MIT licence. Questions: support@automatio.ai
