// Mail box editor JS

(function () {
  var editor = new Quill("#editor", {
    modules: { toolbar: true },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var editor1 = new Quill("#editor1", {
    modules: { toolbar: "#toolbar1" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  // standard Member
  var editorsingle = new Quill("#editorsingle", {
    modules: { toolbar: "#toolbarsingle" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var quillEditorSingle = document.getElementById('toolbarsingle-editor-area');
  editorsingle.on('text-change', function() {
    quillEditorSingle.value = editorsingle.root.innerHTML;
  });

  quillEditorSingle.addEventListener('input', function() {
    editorsingle.root.innerHTML = quillEditorSingle.value;
  });

  // standard Member
  var editormember = new Quill("#editormember", {
    modules: { toolbar: "#toolbarmember" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var quillEditorMember = document.getElementById('toolbarmember-editor-area');
  editormember.on('text-change', function() {
    quillEditorMember.value = editormember.root.innerHTML;
  });

  quillEditorMember.addEventListener('input', function() {
    editormember.root.innerHTML = quillEditorMember.value;
  });

  // Editor Non Member
  var editornonmember = new Quill("#editornonmember", {
    modules: { toolbar: "#toolbarnonmember" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var quillEditorNonMember = document.getElementById('toolbarnonmember-editor-area');
  editornonmember.on('text-change', function() {
    quillEditorNonMember.value = editornonmember.root.innerHTML;
  });

  quillEditorNonMember.addEventListener('input', function() {
    editornonmember.root.innerHTML = quillEditorNonMember.value;
  });

  // Editor Semua Member
  var editorsemua = new Quill("#editorsemua", {
    modules: { toolbar: "#toolbarsemua" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var quillEditorSemua = document.getElementById('toolbarsemua-editor-area');
  editorsemua.on('text-change', function() {
    quillEditorSemua.value = editorsemua.root.innerHTML;
  });

  quillEditorSemua.addEventListener('input', function() {
    editorsemua.root.innerHTML = quillEditorSemua.value;
  });

  // Editor Outer
  var editorouter = new Quill("#editorouter", {
    modules: { toolbar: "#toolbarouter" },
    theme: "snow",
    placeholder: "Enter your messages...",
  });

  var quillEditor = document.getElementById('quill-editor-area');
  editorouter.on('text-change', function() {
    quillEditor.value = editorouter.root.innerHTML;
  });

  quillEditor.addEventListener('input', function() {
    editorouter.root.innerHTML = quillEditor.value;
  });
})();
