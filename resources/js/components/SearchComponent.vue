
<template>
    <ais-instant-search :search-client="searchClient" index-name="Cours">
        <ais-search-box placeholder="Search for videos..." />
        <ais-hits>
            <template slot="item" slot-scope="{ item }">
                <div>
                <h2>{{ item.Titre }}</h2>
                <p>{{ item.Description }}</p>
                </div>
            </template>
        </ais-hits>
    </ais-instant-search>
</template>

<script>
import algoliasearch from 'algoliasearch/lite';

export default {
name: 'SearchComponent',
data() {
    return {
    searchClient: algoliasearch(
        'XCXH5QPDFU',
        '41510c7d2d602230b1cb2f9bc9e5721f'
    ),
    };
},
};
</script>

<style scoped>
/* Add your styles here */
</style>

<template>
    <ais-instant-search :search-client="searchClient" index-name="Cours">
      <div class="search-container">
        <aside>
          <!-- Filter by category -->
          <ais-refinement-list attribute="Catégorie" />
  
          <!-- Filter by price range -->
          <ais-range-input attribute="Domaine" />
        </aside>
        
        <main>
          <ais-search-box placeholder="Search for videos..." />
          <ais-hits>
            <template slot="item" slot-scope="{ item }">
              <div>
                <h2>{{ item.title }}</h2>
                <p>{{ item.description }}</p>
                <p>Catégorie: {{ item.category }}</p>
                <p>Domaine: {{ item.price }}</p>
              </div>
            </template>
          </ais-hits>
        </main>
      </div>
    </ais-instant-search>
  </template>
  
  <script>
  import algoliasearch from 'algoliasearch/lite';
  
  export default {
    name: 'SearchComponent',
    data() {
      return {
        searchClient: algoliasearch(
          'XCXH5QPDFU',
          '41510c7d2d602230b1cb2f9bc9e5721f'
        ),
      };
    },
  };
  </script>
  
  <style scoped>
  .search-container {
    display: flex;
  }
  
  aside {
    width: 20%;
  }
  
  main {
    width: 80%;
  }
  </style>

