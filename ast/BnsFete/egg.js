function __bnsfete_newyoucan(){
    alert("好吧实际上啥也没有！在此祝你新年快乐！");
}
const __secretCommand = "yhnb666lovexi";
let __userCommand = "";
document.addEventListener('keydown', function(event) {
  const key = event.key;
  if (key === "Enter") {
    if (__userCommand === __secretCommand) {
        __bnsfete_newyoucan();
    }
    __userCommand = "";
    return;
  }
  __userCommand += key;
  if (__userCommand.length > __secretCommand.length) {
    __userCommand = "";
  }
});