<div ng-view="" class="ng-scope"><div class="container ng-scope">
  <div class="row">
  <div class="col-md-6 col-md-offset-3">

    <div class="page-header">
      <h1>Simple Nested ToDos <small>AngularJS</small></h1>
    </div>

    <!--  Repeat start, beggining of category group -->
    <!-- ngRepeat: category in data --><div ng-repeat-start="category in data" class="animate-repeat-category ng-scope">
      <button class="btn btn-primary btn-block btn-sm ng-binding" ng-click="toggleCategory(category)">
        Personal
        <span class="expand-indicator ng-hide" ng-show="category.expanded">—</span>
        <span class="expand-indicator" ng-show="!category.expanded">+</span>
      </button>
    </div>

    <!--  Item group inside each category -->
    <div class="list-items animate-show-item ng-scope ng-hide" ng-show="category.expanded" style="">
      <ul>
      <!-- ngRepeat: item in category.items --><li ng-repeat="item in category.items" class="animate-repeat-item ng-scope">
        <span ng-class="{done:item.completed}" ltc-editable="" class-off="done" ng-model="item.name" class="ng-isolate-scope ng-pristine ng-valid">Buy milk</span>
        <button ng-show="!item.completed" ng-click="completeTask(item)" class="btn btn-success btn-xs">done</button>
        <button ng-show="item.completed" ng-click="uncompleteTask(item)" class="btn btn-warning btn-xs ng-hide">reset</button>
        <button ng-click="deleteTask(category, item)" class="btn btn-danger btn-xs">del</button>
      </li><!-- end ngRepeat: item in category.items -->
      </ul>
      <div class="no-items"><small ng-show="category.expanded &amp;&amp; category.items.length==0" class="ng-hide">NO ITEMS!</small></div>
    </div>

    <!--  Repeat end, closing category group -->
    <div ng-repeat-end="" class="ng-scope">
      <button ng-show="category.expanded" class="btn btn-primary btn-block btn-sm animate-show-item ng-binding ng-hide" disabled="disabled" style="">/ Personal</button>
      <hr>
    </div><!-- end ngRepeat: category in data --><div ng-repeat-start="category in data" class="animate-repeat-category ng-scope">
      <button class="btn btn-primary btn-block btn-sm ng-binding" ng-click="toggleCategory(category)">
        Work
        <span class="expand-indicator ng-hide" ng-show="category.expanded">—</span>
        <span class="expand-indicator" ng-show="!category.expanded">+</span>
      </button>
    </div>

    <!--  Item group inside each category -->
    <div class="list-items animate-show-item ng-scope ng-hide" ng-show="category.expanded">
      <ul>
      <!-- ngRepeat: item in category.items --><li ng-repeat="item in category.items" class="animate-repeat-item ng-scope">
        <span ng-class="{done:item.completed}" ltc-editable="" class-off="done" ng-model="item.name" class="ng-isolate-scope ng-pristine ng-valid">Ask for holidays</span>
        <button ng-show="!item.completed" ng-click="completeTask(item)" class="btn btn-success btn-xs">done</button>
        <button ng-show="item.completed" ng-click="uncompleteTask(item)" class="btn btn-warning btn-xs ng-hide">reset</button>
        <button ng-click="deleteTask(category, item)" class="btn btn-danger btn-xs">del</button>
      </li><!-- end ngRepeat: item in category.items -->
      </ul>
      <div class="no-items"><small ng-show="category.expanded &amp;&amp; category.items.length==0" class="ng-hide">NO ITEMS!</small></div>
    </div>

    <!--  Repeat end, closing category group -->
    <div ng-repeat-end="" class="ng-scope">
      <button ng-show="category.expanded" class="btn btn-primary btn-block btn-sm animate-show-item ng-binding ng-hide" disabled="disabled">/ Work</button>
      <hr>
    </div><!-- end ngRepeat: category in data --><div ng-repeat-start="category in data" class="animate-repeat-category ng-scope">
      <button class="btn btn-primary btn-block btn-sm ng-binding" ng-click="toggleCategory(category)">
        Books to read
        <span class="expand-indicator ng-hide" ng-show="category.expanded">—</span>
        <span class="expand-indicator" ng-show="!category.expanded">+</span>
      </button>
    </div>

    <!--  Item group inside each category -->
    <div class="list-items animate-show-item ng-scope ng-hide" ng-show="category.expanded">
      <ul>
      <!-- ngRepeat: item in category.items --><li ng-repeat="item in category.items" class="animate-repeat-item ng-scope">
        <span ng-class="{done:item.completed}" ltc-editable="" class-off="done" ng-model="item.name" class="ng-isolate-scope ng-pristine ng-valid">War and peace</span>
        <button ng-show="!item.completed" ng-click="completeTask(item)" class="btn btn-success btn-xs">done</button>
        <button ng-show="item.completed" ng-click="uncompleteTask(item)" class="btn btn-warning btn-xs ng-hide">reset</button>
        <button ng-click="deleteTask(category, item)" class="btn btn-danger btn-xs">del</button>
      </li><!-- end ngRepeat: item in category.items --><li ng-repeat="item in category.items" class="animate-repeat-item ng-scope">
        <span ng-class="{done:item.completed}" ltc-editable="" class-off="done" ng-model="item.name" class="ng-isolate-scope ng-pristine ng-valid">1Q84</span>
        <button ng-show="!item.completed" ng-click="completeTask(item)" class="btn btn-success btn-xs">done</button>
        <button ng-show="item.completed" ng-click="uncompleteTask(item)" class="btn btn-warning btn-xs ng-hide">reset</button>
        <button ng-click="deleteTask(category, item)" class="btn btn-danger btn-xs">del</button>
      </li><!-- end ngRepeat: item in category.items -->
      </ul>
      <div class="no-items"><small ng-show="category.expanded &amp;&amp; category.items.length==0" class="ng-hide">NO ITEMS!</small></div>
    </div>

    <!--  Repeat end, closing category group -->
    <div ng-repeat-end="" class="ng-scope">
      <button ng-show="category.expanded" class="btn btn-primary btn-block btn-sm animate-show-item ng-binding ng-hide" disabled="disabled">/ Books to read</button>
      <hr>
    </div><!-- end ngRepeat: category in data -->
        <div class="form-group" ng-class="{'has-error': errorNewCategory}">
      <label for="categoryName">Add new category:</label>
      <input id="categoryName" class="form-control ng-pristine ng-valid" type="text" placeholder="type category name" ng-model="newCategoryName" ng-enter="addCategory()">
    </div>

    <hr>

    <div class="form-group">
      <button ng-click="addCategory()" class="btn btn-primary btn-xs">add</button>
    </div>
    <hr>

    <div class="form-group" ng-class="{'has-error': errorNewTask}">
      <label for="taskName">Add new task to category:</label>
      <input id="taskName" class="form-control ng-pristine ng-valid" type="text" placeholder="type task name" ng-model="newTaskName" ng-enter="addTask()">
    </div>
    <div class="form-group">
      <select class="form-control ng-pristine ng-valid" ng-model="selectedCategory" ng-options="c.name for c in data"><option value="0" selected="selected">Personal</option><option value="1">Work</option><option value="2">Books to read</option></select>
    </div>

    <div class="form-group">
      <button ng-click="addTask()" class="btn btn-primary btn-xs">add</button>
    </div>

  </div>
  </div>
</div></div>